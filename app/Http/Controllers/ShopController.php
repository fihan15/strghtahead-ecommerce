<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\ProductRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index(Request $request){
        $size = $request->query('size') ? $request->query('size') : 12;
        $o_column = "";
        $o_order = "";
        $order = $request->query('order') ? $request->query('order') : -1;
        $f_categories = $request->query('categories');
        $min_price = $request->query('min') ? $request->query('min') : 1;
        $max_price = $request->query('max') ? $request->query('max') : 10000000;
        switch($order){
            case 1:
                $o_column='created_at';
                $o_order='DESC';
                break;
            case 2:
                $o_column='created_at';
                $o_order='ASC';
                break;
            case 3:
                $o_column='sale_price';
                $o_order='ASC';
                break;
            case 4:
                $o_column='sale_price';
                $o_order='DESC';
                break;
            default:
                $o_column = 'id';
                $o_order = 'DESC';
        }
        $categories = Category::orderBy('name','ASC')->get();
        $products = Product::leftJoin('transaction__details', function ($join) {
                        $join->on('products.id', '=', 'transaction__details.id_produk')
                            ->whereNotNull('transaction__details.jumlah_rating');
                    })
                    ->select(
                        'products.id',
                        'products.name',
                        'products.slug',
                        'products.category_id',
                        'products.regular_price',
                        'products.sale_price',
                        'products.image',
                        'products.created_at',
                        DB::raw('AVG(transaction__details.jumlah_rating) as avg_rating'),
                        DB::raw('COUNT(transaction__details.jumlah_rating) as total_review')
                    )
                    ->where(function($query) use($f_categories){
                        $query->whereIn('category_id', explode(',', $f_categories))
                            ->orWhereRaw("'".$f_categories."'=''");
                    })
                    ->where(function($query) use($min_price,$max_price){
                        $query->whereBetween('regular_price',[$min_price,$max_price])
                            ->orWhereBetween('sale_price',[$min_price,$max_price]);
                    })
                    ->groupBy(
                        'products.id',
                        'products.name',
                        'products.slug',
                        'products.category_id',
                        'products.regular_price',
                        'products.sale_price',
                        'products.image',
                        'products.created_at'
                    )
                    ->orderBy($o_column, $o_order)
                    ->paginate($size);
        
        return view('shop',compact('products','size','order','categories','f_categories','min_price','max_price'));
    }

    public function product_details($product_slug) 
    {
        $product = Product::where('slug', $product_slug)->firstOrFail();

        $rating = DB::table('transaction__details')
            ->where('id_produk', $product->id)
            ->whereNotNull('jumlah_rating')
            ->selectRaw('AVG(jumlah_rating) as avg_rating, COUNT(jumlah_rating) as total_review')
            ->first();

        $reviews = DB::table('transaction__details')
            ->join('transactions', 'transactions.id_transaction', '=', 'transaction__details.id_transaction')
            ->join('users', 'users.id', '=', 'transactions.id_member_beli')
            ->where('transaction__details.id_produk', $product->id)
            ->whereNotNull('transaction__details.jumlah_rating')
            ->select(
                'users.name as reviewer_name',
                'transaction__details.jumlah_rating',
                'transaction__details.ulasan_rating',
                'transaction__details.waktu_rating'
            )
            ->orderBy('transaction__details.waktu_rating', 'DESC')
            ->get();

        $rproducts = app(ProductRecommendationService::class)->recommendFor($product, 8);

        return view('details', compact('product','rproducts','rating','reviews'));
    }
}
