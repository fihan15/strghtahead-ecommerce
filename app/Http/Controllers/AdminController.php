<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Slide;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AdminController extends Controller
{
    public function index()
    {
        $totalOrders = Transaction::count();
        $totalAmount = Transaction::sum('bayar_transaksi');
        $pendingOrders = Transaction::where('status_transaksi', 'Menunggu Pembayaran')->count();
        $pendingAmount = Transaction::where('status_transaksi', 'Menunggu Pembayaran')->sum('total_transaksi');
        $deliveredOrders = Transaction::where('status_transaksi', 'Selesai')->count();
        $deliveredAmount = Transaction::where('status_transaksi', 'Selesai')->sum('bayar_transaksi');
        $canceledOrders = Transaction::where('status_transaksi', 'Dibatalkan')->count();
        $canceledAmount = Transaction::where('status_transaksi', 'Dibatalkan')->sum('total_transaksi');

        $now = Carbon::now();
        $lastMonth = Carbon::now()->copy()->subMonth();

        $thisMonthRevenue = Transaction::whereMonth('tanggal_transaksi', $now->month)
            ->whereYear('tanggal_transaksi', $now->year)
            ->sum('bayar_transaksi');

        $lastMonthRevenue = Transaction::whereMonth('tanggal_transaksi', $lastMonth->month)
            ->whereYear('tanggal_transaksi', $lastMonth->year)
            ->sum('bayar_transaksi');

        $thisMonthOrders = Transaction::whereMonth('tanggal_transaksi', $now->month)
            ->whereYear('tanggal_transaksi', $now->year)
            ->count();

        $lastMonthOrders = Transaction::whereMonth('tanggal_transaksi', $lastMonth->month)
            ->whereYear('tanggal_transaksi', $lastMonth->year)
            ->count();

        $revenueGrowth = $lastMonthRevenue > 0
            ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100
            : 100;

        $orderGrowth = $lastMonthOrders > 0
            ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100
            : 100;

        $year = Carbon::now()->year;
        $monthlyData = Transaction::selectRaw('
                MONTH(tanggal_transaksi) as month,
                SUM(bayar_transaksi) as revenue,
                COUNT(*) as orders
            ')
            ->whereYear('tanggal_transaksi', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Label bulan Jan–Dec
        $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

        // Isi default 0
        $revenues = array_fill(0, 12, 0);
        $orders   = array_fill(0, 12, 0);

        foreach ($monthlyData as $data) {
            $index = $data->month - 1; // bulan mulai dari 1
            $revenues[$index] = (float) $data->revenue;
            $orders[$index]   = (int) $data->orders;
        }

        $recentOrders = Transaction::whereDate(
                'tanggal_transaksi',
                '>=',
                Carbon::now()->subDays(3)
            )
            ->orderBy('tanggal_transaksi', 'desc')
            ->limit(10)
            ->get();

        return view('admin.index', compact(
            'totalOrders',
            'totalAmount',
            'pendingOrders',
            'pendingAmount',
            'deliveredOrders',
            'deliveredAmount',
            'canceledOrders',
            'canceledAmount',
            'labels',
            'revenues',
            'orders',
            'thisMonthRevenue',
            'thisMonthOrders',
            'revenueGrowth',
            'orderGrowth',
            'recentOrders'
        ));
    }

    public function categories()
    {
        $categories = Category::orderBy('id','DESC')->paginate(10);

        return view('admin.categories',compact('categories'));
    }

    public function category_add()
    {
        return view('admin.category-add');
    }

    public function category_store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:categories,slug',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048'
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $image = $request->file('image');
        $file_extention = $request->file('image')->extension();
        $file_name = Carbon::now()->timestamp . '.' . $file_extention;
        $this->GenerateCategoryThumbailsImage($image, $file_name);
        $category->image = $file_name;
        $category->save();
        return redirect()->route('admin.categories')->with('status', 'Category has been added successfully!');
    }

    public function GenerateCategoryThumbailsImage($image, $imageName)
    {
        $destinationPath = public_path('uploads/categories');
        $img = Image::read($image->path());
        $img->cover(124, 124, "top");
        $img->resize(124, 124, function($constraint){
            $constraint->aspectRatio();
        })->save($destinationPath.'/'.$imageName);
    }

    public function category_edit($id)
    {
        $category = Category::find($id);
        return view('admin.category-edit',compact('category'));
    }

    public function category_update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:categories,slug,'.$request->id,
            'image' => 'mimes:png,jpg,jpeg|max:2048'
        ]);

        $category = Category::find($request->id);
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        if($request->hasFile('image')){
            if(File::exists(public_path('uploads/categories').'/'.$category->image))
            {
                File::delete(public_path('uploads/categories').'/'.$category->image);
            }
            $image = $request->file('image');
            $file_extention = $request->file('image')->extension();
            $file_name = Carbon::now()->timestamp . '.' . $file_extention;
            $this->GenerateCategoryThumbailsImage($image, $file_name);
            $category->image = $file_name;
        }

        $category->save();
        return redirect()->route('admin.categories')->with('status', 'Category has been updated successfully!');
    }

    public function category_delete($id)
    {
        $category = Category::find($id);
        if(File::exists(public_path('uploads/categories').'/'.$category->image))
        {
            File::delete(public_path('uploads/categories').'/'.$category->image);
        }
        $category->delete();
        return redirect()->route('admin.categories')->with('status', 'Category has been deleted successfully!');
    }

    public function products()
    {
        $products = Product::orderBy('created_at','DESC')->paginate(10);
        return view('admin.products',compact('products'));
    }

    public function product_add()
    {
        $categories = Category::select('id','name')->orderBy('name')->get();
        return view('admin.product-add',compact('categories'));
    }

    public function product_store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:products,slug',
            'short_description' => 'required',
            'description' => 'required',
            'regular_price' => 'required',
            'sale_price' => 'nullable',
            'SKU' => 'required',
            'stock_status' => 'required',
            'featured' => 'required',
            'quantity' => 'required',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            'category_id' => 'required'
        ]);

        $product = new Product();
        $product -> name = $request->name;
        $product -> slug = Str::slug($request->slug);
        $product -> short_description = $request->short_description;
        $product -> description = $request->description;
        $product -> regular_price = $request->regular_price;
        $product -> sale_price = $request->sale_price ?? null;
        $product -> SKU = $request->SKU;
        $product -> stock_status = $request->stock_status;
        $product -> featured = $request->featured;
        $product -> quantity = $request->quantity;
        $product -> category_id = $request->category_id;

        $current_timestamp = Carbon::now()->timestamp;

        if($request->hasFile('image'))
        {
            $image = $request->file('image');
            $imageName = $current_timestamp . '.' . $image->extension();
            $this->GenerateProductThumbailImage($image, $imageName);
            $product->image = $imageName;
        }

        $gallery_arr = array();
        $gallery_images = "";
        $counter = 1;

        if($request->hasFile('images'))
        {
            $allowedfileExtion = ['jpg','png','jpeg'];
            $files = $request->file('images');
            foreach($files as $file)
            {
                $gextension = $file->getClientOriginalExtension();
                $gcheck = in_array($gextension,$allowedfileExtion);
                if($gcheck)
                {
                    $gfileName = $current_timestamp . '.' . $counter . '.' . $gextension;
                    $this->GenerateProductThumbailImage($file, $gfileName);
                    array_push($gallery_arr,$gfileName);
                    $counter = $counter + 1;
                }
            }
            $gallery_images = implode(',',$gallery_arr);
        }
        $product->images = $gallery_images;
        $product->save();
        return redirect()->route('admin.products')->with('status', 'Product has been added successfully!');
    }

    public function GenerateProductThumbailImage($image, $imageName)
    {
        $destinationPathThumbnail = public_path('uploads/products/thumbnails');
        $destinationPath = public_path('uploads/products');
        $img = Image::read($image->path());
        $img->cover(540, 689, "top");
        $img->resize(540, 689, function($constraint){
            $constraint->aspectRatio();
        })->save($destinationPath.'/'.$imageName);

        $img->resize(104, 104, function($constraint){
            $constraint->aspectRatio();
        })->save($destinationPathThumbnail.'/'.$imageName);
    }

    public function product_edit($id)
    {
        $product = Product::find($id);
        $categories = Category::select('id','name')->orderBy('name')->get();
        return view('admin.product-edit',compact('product','categories'));
    }

    public function product_update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:products,slug,'.$request->id,
            'short_description' => 'required',
            'description' => 'required',
            'regular_price' => 'required',
            'sale_price' => 'nullable',
            'SKU' => 'required',
            'stock_status' => 'required',
            'featured' => 'required',
            'quantity' => 'required',
            'image' => 'mimes:png,jpg,jpeg|max:2048',
            'category_id' => 'required'
        ]);

        $product = Product::find($request->id);
        $product -> name = $request->name;
        $product -> slug = Str::slug($request->slug);
        $product -> short_description = $request->short_description;
        $product -> description = $request->description;
        $product -> regular_price = $request->regular_price;
        $product -> sale_price = $request->sale_price ?? null;
        $product -> SKU = $request->SKU;
        $product -> stock_status = $request->stock_status;
        $product -> featured = $request->featured;
        $product -> quantity = $request->quantity;
        $product -> category_id = $request->category_id;

        $current_timestamp = Carbon::now()->timestamp;

        if($request->hasFile('image'))
        {
            if(File::exists(public_path('uploads/products').'/'.$product->image))
            {
                File::delete(public_path('uploads/products').'/'.$product->image);
            }
            if(File::exists(public_path('uploads/products/thumbnails').'/'.$product->image))
            {
                File::delete(public_path('uploads/products/thumbnails').'/'.$product->image);
            }
            $image = $request->file('image');
            $imageName = $current_timestamp . '.' . $image->extension();
            $this->GenerateProductThumbailImage($image, $imageName);
            $product->image = $imageName;
        }

        $gallery_arr = array();
        $gallery_images = "";
        $counter = 1;

        if($request->hasFile('images'))
        {
            foreach(explode(',',$product->images) as $ofile)
            {
                if(File::exists(public_path('uploads/products').'/'.$ofile))
                {
                    File::delete(public_path('uploads/products').'/'.$ofile);
                }
                if(File::exists(public_path('uploads/products/thumbnails').'/'.$ofile))
                {
                    File::delete(public_path('uploads/products/thumbnails').'/'.$ofile);
                }
            }

            $allowedfileExtion = ['jpg','png','jpeg'];
            $files = $request->file('images');
            foreach($files as $file)
            {
                $gextension = $file->getClientOriginalExtension();
                $gcheck = in_array($gextension,$allowedfileExtion);
                if($gcheck)
                {
                    $gfileName = $current_timestamp . '.' . $counter . '.' . $gextension;
                    $this->GenerateProductThumbailImage($file, $gfileName);
                    array_push($gallery_arr,$gfileName);
                    $counter = $counter + 1;
                }
            }
            $gallery_images = implode(',',$gallery_arr);
            $product->images = $gallery_images;
        }
        
        $product->save();
        return redirect()->route('admin.products')->with('status', 'Product has been updated successfully!');
    }

    public function product_delete($id)
    {
        $product = Product::find($id);
        if(File::exists(public_path('uploads/products').'/'.$product->image))
        {
            File::delete(public_path('uploads/products').'/'.$product->image);
        }
        if(File::exists(public_path('uploads/products/thumbnails').'/'.$product->image))
        {
            File::delete(public_path('uploads/products/thumbnails').'/'.$product->image);
        }

        foreach(explode(',',$product->images) as $ofile)
        {
            if(File::exists(public_path('uploads/products').'/'.$ofile))
            {
                File::delete(public_path('uploads/products').'/'.$ofile);
            }
            if(File::exists(public_path('uploads/products/thumbnails').'/'.$ofile))
            {
                File::delete(public_path('uploads/products/thumbnails').'/'.$ofile);
            }
        }

        $product->delete();
        return redirect()->route('admin.products')->with('status', 'Product has been deleted successfully!');
    }

    public function coupons()
    {
        $coupons = Coupon::orderBy('expiry_date','DESC')->paginate(12);
        return view('admin.coupons',compact('coupons'));
    }

    public function coupon_add()
    {
        return view('admin.coupon-add');
    }

    public function coupon_store(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'type' => 'required',
            'value' => 'required|numeric',
            'cart_value' => 'required|numeric',
            'expiry_date' => 'required|date'
        ]);

        $coupon = new Coupon();
        $coupon->code = $request->code;
        $coupon->type = $request->type;
        $coupon->value = $request->value;
        $coupon->cart_value = $request->cart_value;
        $coupon->expiry_date = $request->expiry_date;
        $coupon->save();
        return redirect()->route('admin.coupons')->with('status', 'Coupon has been added successfully!');
    }

    public function coupon_edit($id)
    {
        $coupon = Coupon::find($id);
        return view('admin.coupon-edit',compact('coupon'));
    }

    public function coupon_update(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'type' => 'required',
            'value' => 'required|numeric',
            'cart_value' => 'required|numeric',
            'expiry_date' => 'required|date'
        ]);

        $coupon = Coupon::find($request->id);
        $coupon->code = $request->code;
        $coupon->type = $request->type;
        $coupon->value = $request->value;
        $coupon->cart_value = $request->cart_value;
        $coupon->expiry_date = $request->expiry_date;
        $coupon->save();
        return redirect()->route('admin.coupons')->with('status', 'Coupon has been updated successfully!');
    }

    public function coupon_delete($id)
    {
        $coupon = Coupon::find($id);
        $coupon->delete();
        return redirect()->route('admin.coupons')->with('status', 'Coupon has been deleted successfully!');
    }

    public function slides()
    {
        $slides = Slide::orderBy('id','desc')->paginate(12);
        return view('admin.slides',compact('slides'));
    }

    public function slide_add()
    {
        return view('admin.slide-add');
    }

    public function slide_store(Request $request)
    {
        $request->validate([
            'tagline'=> 'required',
            'title'=> 'required',
            'subtitle'=> 'required',
            'link'=> 'required',
            'status'=> 'required',
            'image'=> 'required|mimes:png,jpg,jpeg|max:2048'
        ]);
        $slide = new Slide();
        $slide->tagline = $request->tagline;
        $slide->title = $request->title;
        $slide->subtitle = $request->subtitle;
        $slide->link = $request->link;
        $slide->status = $request->status;

        $image = $request->file('image');
        $file_extention = $request->file('image')->extension();
        $file_name = Carbon::now()->timestamp.'.'.$file_extention;
        $this->GenerateSlideThumbailsImage($image,$file_name);
        $slide->image = $file_name;
        $slide->save();
        return redirect()->route('admin.slides')->with('status','Slide added successfully!');
    }

    public function GenerateSlideThumbailsImage($image, $imageName)
    {
        $destinationPath = public_path('uploads/slides');
        $img = Image::read($image->path());
        $img->cover(400, 690, "top");
        $img->resize(400, 690, function($constraint){
            $constraint->aspectRatio();
        })->save($destinationPath.'/'.$imageName);
    }

    public function slide_edit($id)
    {
        $slide = Slide::find($id);
        return view('admin.slide-edit', compact('slide'));
    }

    public function slide_update( Request $request)
    {
        $request->validate([
            'tagline'=> 'required',
            'title'=> 'required',
            'subtitle'=> 'required',
            'link'=> 'required',
            'status'=> 'required',
            'image'=> 'mimes:png,jpg,jpeg|max:2048'
        ]);
        $slide = Slide::find($request->id);
        $slide->tagline = $request->tagline;
        $slide->title = $request->title;
        $slide->subtitle = $request->subtitle;
        $slide->link = $request->link;
        $slide->status = $request->status;

        if($request->hasFile('image')){
            if(File::exists(public_path('uploads/slides').'/'.$slide->image))
            {
                File::delete(public_path('uploads/slides').'/'.$slide->image);
            }
            $image = $request->file('image');
            $file_extention = $request->file('image')->extension();
            $file_name = Carbon::now()->timestamp.'.'.$file_extention;
            $this->GenerateSlideThumbailsImage($image,$file_name);
            $slide->image = $file_name;
        }
        $slide->save();
        return redirect()->route('admin.slides')->with('status','Slide updated successfully!');
    }

    public function slide_delete($id){
        $slide = Slide::find($id);
        if(File::exists(public_path('uploads/slides').'/'.$slide->image))
        {
            File::delete(public_path('uploads/slides').'/'.$slide->image);
        }
        $slide->delete();
        return redirect()->route('admin.slides')->with('status','Slide deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $results = Product::where('name', 'LIKE', "%{$query}%")->get()->take(8);
        return response()->json($results);
    }

    public function settings()
    {
        $admin = Auth::user();
        return view('admin.settings', compact('admin'));
    }

    public function settings_update(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'mobile' => 'required|digits_between:10,15',
            'email' => 'required|email:rfc,dns|unique:users,email,' . $admin->id,

            'old_password' => 'nullable|required_with:password',
            'password' => [
                'nullable',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 3 characters',

            'mobile.required' => 'Mobile number is required',
            'mobile.digits_between' => 'Mobile number must be 10–15 digits',

            'email.required' => 'Email address is required',
            'email.email' => 'Email format is invalid',
            'email.unique' => 'Email is already in use',

            'old_password.required_with' => 'Old password is required to change password',

            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'New password confirmation does not match',
            'password.regex' => 'Password must contain uppercase, lowercase, and number',
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->old_password, $admin->password)) {
                throw ValidationException::withMessages([
                    'old_password' => 'Old password is incorrect'
                ]);
            }

            $admin->password = Hash::make($request->password);
        }

        $admin->name   = $request->name;
        $admin->mobile = $request->mobile;
        $admin->email  = $request->email;
        $admin->save();

        return back()->with('status', 'Account settings updated successfully');
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function user_edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user-edit', compact('user'));
    }

    public function user_update(Request $request)
    {
        $user = User::findOrFail($request->id);

        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'mobile' => 'required|digits_between:10,15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ], [
            'name.required' => 'Name is required',
            'mobile.required' => 'Mobile number is required',
            'email.unique' => 'Email is already in use',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        $user->name   = $request->name;
        $user->mobile = $request->mobile;
        $user->email  = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users')->with('status', 'User updated successfully');
    }

    public function contacts()
    {
        $contacts = Contact::orderBy('created_at','desc')->paginate(10);
        return view('admin.contacts',compact('contacts'));
    }

    public function contacts_delete($id)
    {
        $contacts = Contact::find($id);
        $contacts->delete();
        return redirect()->route('admin.contacts')->with('status','Message deleted successfully');
    }

    public function orders()
    {
        $orders = Transaction::orderBy('created_at','desc')->paginate(12);
        return view('admin.orders',compact('orders'));

    }

    public function order_details($id)
    {
        $order = DB::table('transactions')
            ->join('users as buyer', 'buyer.id', '=', 'transactions.id_member_beli')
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
            ->paginate(10);;

        return view('admin.order-details', compact('order', 'items'));
    }

    public function updateResi(Request $request, $id)
    {
        $request->validate([
            'resi_ekspedisi' => 'required|string|max:255',
        ]);

        DB::table('transactions')
            ->where('id_transaction', $id)
            ->update([
                'resi_ekspedisi' => $request->resi_ekspedisi,
                'status_transaksi' => 'Dikirim',
            ]);

        return back()->with('success', 'Nomor resi berhasil disimpan');
    }


}