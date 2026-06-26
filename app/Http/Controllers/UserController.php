<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Midtrans\Config;
use Midtrans\Snap;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('user.index', compact('user'));
    }

    public function orders()
    {
        $orders = DB::table('transactions as t')
            ->leftJoin('transaction__details as td', 'td.id_transaction', '=', 't.id_transaction')
            ->where('t.id_member_beli', Auth::id())
            ->select(
                't.id_transaction',
                't.kode_transaksi',
                't.tanggal_transaksi',
                't.status_transaksi',
                't.total_transaksi',
                't.resi_ekspedisi',
                DB::raw('SUM(td.jumlah_beli) as total_item')
            )
            ->groupBy(
                't.id_transaction',
                't.kode_transaksi',
                't.tanggal_transaksi',
                't.status_transaksi',
                't.total_transaksi',
                't.resi_ekspedisi'
            )
            ->orderBy('t.tanggal_transaksi', 'desc')
            ->paginate(10);

        return view('user.orders', compact('orders'));
    }

    public function order_details($id)
    {
        $order = DB::table('transactions')
            ->join('users as buyer', 'buyer.id', '=', 'transactions.id_member_beli')
            ->where('transactions.id_member_beli', Auth::id())
            ->where('transactions.id_transaction', $id)
            ->select(
                'transactions.*',
                'buyer.name as buyer_name',
                'buyer.email as buyer_email',
                'buyer.mobile as buyer_mobile',
                'buyer.nama_distrik as buyer_distrik'
            )
            ->first();

        if (!$order) {
            abort(404);
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $snapToken = $order->snap_token;
        if (!$order->snap_token) {
            $params = [
                'transaction_details' => [
                    'order_id' => $order->kode_transaksi,
                    'gross_amount' => $order->total_transaksi,
                ],
                'customer_details' => [
                    'first_name' => $order->buyer_name,
                    'email' => $order->buyer_email,
                    'phone' => $order->buyer_mobile,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);

            DB::table('transactions')
                ->where('id_transaction', $id)
                ->update(['snap_token' => $snapToken]);
        }

        $items = DB::table('transaction__details')
            ->join('products', 'products.id', '=', 'transaction__details.id_produk')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('transaction__details.id_transaction', $id)
            ->select(
                'transaction__details.*',
                'products.name as product_name',
                'products.image',
                'products.SKU',
                'products.regular_price',
                'categories.name as category_name'
            )
            ->paginate(10);

        return view('user.order-details', compact('order', 'items', 'snapToken'));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'id_transaksi_detail' => 'required|array',
            'jumlah_rating' => 'required|array',
            'ulasan_rating' => 'nullable|array',
        ]);

        foreach ($request->id_transaksi_detail as $index => $idDetail) {

            if (empty($request->jumlah_rating[$index])) {
                continue;
            }

            DB::table('transaction__details')
                ->where('id_transaction_detail', $idDetail)
                ->whereNull('jumlah_rating')
                ->update([
                    'jumlah_rating' => $request->jumlah_rating[$index],
                    'ulasan_rating' => $request->ulasan_rating[$index] ?? null,
                    'waktu_rating'  => Carbon::now(),
                ]);
        }

        return back()->with('success', 'Ulasan berhasil disimpan');
    }

    public function confirmReceived($id)
    {
        $order = DB::table('transactions')
            ->where('id_transaction', $id)
            ->first();

        if (!$order) {
            abort(404);
        }

        if ($order->status_transaksi !== 'Dikirim') {
            return redirect()->back()
                ->with('error', 'Pesanan tidak dapat dikonfirmasi.');
        }

        DB::table('transactions')
            ->where('id_transaction', $id)
            ->update([
                'status_transaksi' => 'Selesai'
            ]);

        return redirect()->back()
            ->with('success', 'Pesanan berhasil dikonfirmasi diterima.');
    }

    public function accountDetails()
    {
        $users = Auth::user();
        return view('user.account-details', compact('users'));
    }

    public function updateAccountDetails(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'mobile' => 'required|digits_between:10,15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'alamat' => 'required', 'string',
            'kode_distrik' => 'required|string|max:50',
            'nama_distrik' => 'required|string|max:100',
        ], [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 3 characters',
            'mobile.required' => 'Mobile number is required',
            'mobile.digits_between' => 'Mobile number must be between 10 and 15 digits',
            'email.required' => 'Email is required',
            'email.email' => 'Email format is invalid',
            'email.unique' => 'Email is already in use',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Password confirmation does not match',
            'alamat.required' => 'Alamat is required',
            'kode_distrik.required' => 'District is required',
            'nama_distrik.required' => 'District name is required',
        ]);

        $user->name   = $request->name;
        $user->mobile = $request->mobile;
        $user->email  = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->alamat  = $request->alamat;
        $user->kode_distrik  = $request->kode_distrik;
        $user->nama_distrik  = $request->nama_distrik;
        $user->save();

        return back()->with('success', 'Account updated successfully');
    }

}
