<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\User;
use Carbon\Carbon;
use Midtrans\Snap;
use Midtrans\Config;
use App\Services\OngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Surfsidemedia\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::instance('cart')->content();
        return view('cart',compact('items'));
    }

    public function add_to_cart(Request $request)
    {
        Cart::instance('cart')->add($request->id,$request->name,$request->quantity,$request->price)->associate('App\Models\Product');
        $this->updateDiscountOrRemove();
        if (Auth::check()) {
            Cart::instance('cart')->store(Auth::id()); 
        }
        return redirect()->back();
    }

    public function increase_cart_quantity($rowID)
    {
        $product = Cart::instance('cart')->get($rowID);
        $qty = $product->qty + 1;
        Cart::instance('cart')->update($rowID,$qty);
        if (Auth::check()) {
            Cart::instance('cart')->store(Auth::id()); 
        }
        return redirect()->back();
    }
    public function decrease_cart_quantity($rowID)
    {
        $product = Cart::instance('cart')->get($rowID);
        $qty = $product->qty - 1;
        Cart::instance('cart')->update($rowID,$qty);
        if (Auth::check()) {
            Cart::instance('cart')->store(Auth::id()); 
        }
        return redirect()->back();
    }

    public function remove_item($rowID)
    {
        Cart::instance('cart')->remove($rowID);
        if (Auth::check()) {
            Cart::instance('cart')->store(Auth::id()); 
        }
        $this->updateDiscountOrRemove();
        return redirect()->back();
    }

    public function empty_cart()
    {
        Cart::instance('cart')->destroy();
        if (Auth::check()) {
            Cart::instance('cart')->store(Auth::id()); 
        }
        
        $this->removeCoupon();
        return redirect()->back();
    }

    public function apply_coupon_code(Request $request)
    {
        $coupon_code = $request->coupon_code;
        $cartSubtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
        if (isset($coupon_code)) {
            $coupon = Coupon::where('code', $coupon_code)
                    ->where('expiry_date', '>=', Carbon::today())
                    ->where('cart_value', '<=', $cartSubtotal)
                    ->first();
            if(!$coupon)
            {
                return redirect()->back()->with('error', 'Invalid coupon code!');
            }
            else
            {
                Session::put('coupon', [
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'value' => $coupon->value,
                    'cart_value' => $coupon->cart_value
                ]);
                $this->calculateDiscount();
                return redirect()->back()->with('success', 'Coupon has been applied');
            }
        } else {
            return redirect()->back()->with('error', 'Invalid coupon code!');
        }
    }

    public function calculateDiscount()
    {
        $discount = 0;
        $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));

        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');

            if ($subtotal < $coupon['cart_value']) {
                $this->removeCoupon();
                return;
            }

            if ($coupon['type'] === 'fixed') {
                $discount = floatval($coupon['value']);
            } else {
                $discount = ($subtotal * floatval($coupon['value'])) / 100;
            }
        }

        $subtotalAfterDiscount = $subtotal - $discount;
        $totalAfterDiscount = $subtotalAfterDiscount;

        Session::put('discounts', [
            'discount' => $discount,
            'subtotal' => $subtotalAfterDiscount,
            'total' => $totalAfterDiscount
        ]);
    }

    public function remove_coupon_code()
    {
        $this->removeCoupon();
        return back()->with('success', 'Coupon has been removed');
    }

    private function removeCoupon()
    {
        Session::forget('coupon');
        Session::forget('discounts');
    }

    private function updateDiscountOrRemove()
    {
        if (Session::has('coupon')) {
            $this->calculateDiscount();
        }
    }

    public function checkout()
    {
        if(!Auth::check ()) {
            return redirect()->route('login');
        }
        $seller = User::find(1);
        $buyer = Auth::user();
        $items = Cart::instance('cart')->content();
        $totalWeight = 200;

        $ongkirService = new OngkirService();
        $shippingOptions = $ongkirService->biaya(
            $seller->kode_distrik,
            $buyer->kode_distrik,
            $totalWeight
        );
        return view('checkout', [
            'items' => $items,
            'seller' => $seller,
            'buyer' => $buyer,
            'totalWeight' => $totalWeight,
            'shippingOptions' => $shippingOptions,
        ]);
    }

    public function confirmAndPay(Request $request)
    {
        DB::beginTransaction();

        try {
            $cartItems = Cart::instance('cart')->content();
            if ($cartItems->count() == 0) {
                return redirect()->back()->with('error', 'Cart kosong');
            }

            $kodeTransaksi = 'TRX-' . strtoupper(Str::random(10));
            $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
            $diskon = Session::has('discounts') ? Session::get('discounts')['discount'] : 0;

            $ongkir = (int) $request->ongkir;
            if ($ongkir <= 0) {
                return back()->with('error', 'Ongkir belum dipilih');
            }

            $total = ($subtotal - $diskon) + $ongkir;
            $penjual = User::find(1);
            $pembeli = Auth::user();

            $diskonPersen = 0;
            if (Session::has('coupon')) {
                $coupon = Session::get('coupon');
                if ($coupon['type'] === 'percent') {
                    $diskonPersen = $coupon['value']; // misal 10 (%)
                }
            }

            $idTransaksi = DB::table('transactions')->insertGetId([
                'kode_transaksi'     => $kodeTransaksi,
                'id_member_beli'     => $pembeli->id,
                'id_member_jual'     => $penjual->id,
                'tanggal_transaksi' => now(),
                'belanja_transaksi' => $subtotal,
                'ongkir_transaksi'  => $ongkir,
                'total_transaksi'   => $total,
                'bayar_transaksi'   => 0,
                'status_transaksi'  => 'Menunggu Pembayaran',
                'nama_pengirim'     => $penjual->name,
                'wa_pengirim'       => $penjual->mobile ?? '-',
                'alamat_pengirim'   => $penjual->alamat ?? '-',
                'distrik_pengirim'  => $penjual->kode_distrik,
                'nama_penerima'     => $pembeli->name,
                'wa_penerima'       => $pembeli->mobile ?? '-',
                'alamat_penerima'   => $pembeli->alamat ?? '-',
                'distrik_penerima'  => $pembeli->kode_distrik,
                'nama_ekspedisi'    => $request->ekspedisi,
                'layanan_ekspedisi' => $request->layanan,
                'estimasi_ekspedisi'=> $request->estimasi,
                'berat_ekspedisi'   => $request->berat,
                'kode_kupon'        => Session::get('coupon.code'),
                'diskon_kupon'      => $diskon,
                'diskon_persen'     => $diskonPersen,
            ]);

            foreach ($cartItems as $item) {
                DB::table('transaction__details')->insert([
                    'id_transaction' => $idTransaksi,
                    'id_produk'    => $item->id,
                    'nama_beli'    => $item->name,
                    'harga_beli'   => $item->price,
                    'jumlah_beli'  => $item->qty,
                ]);
            }

            DB::commit();
            Cart::instance('cart')->destroy();
            if (Auth::check()) {
                Cart::instance('cart')->store(Auth::id());
            }
            $this->removeCoupon();
            return redirect()->route('confirmation', $kodeTransaksi);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }

    public function confirmation($kode)
    {
        $transaksi = DB::table('transactions')
            ->where('kode_transaksi', $kode)
            ->first();

        if (!$transaksi) {
            abort(404);
        }

        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $transaksi->kode_transaksi,
                'gross_amount' => $transaksi->total_transaksi,
            ],
            'customer_details' => [
                'first_name' => $transaksi->nama_penerima,
                'phone' => $transaksi->wa_penerima,
            ],
        ];

        if ($transaksi->snap_token) {
            $snapToken = $transaksi->snap_token;
        } else {
            $snapToken = Snap::getSnapToken($params);

            DB::table('transactions')
                ->where('id_transaction', $transaksi->id_transaction)
                ->update(['snap_token' => $snapToken]);
        }


        return view('order-confirmation', ['transaksi' => $transaksi,'snapToken' => $snapToken,]);
    }
}
