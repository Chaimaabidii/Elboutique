<?php

namespace App\Http\Controllers;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Coupon;
use App\Models\Transaction;
use App\Models\Order;
use App\Models\Slide;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;



class AdminController extends Controller
{
   
    public function index()
    {
        $orders = Order::orderBy('created_at', 'DESC')->get()->take(10);
    
        $dashboardDatas = DB::select("SELECT SUM(total) AS TotalAmount,
                                              SUM(IF(status='ordered', total, 0)) AS TotalOrderedAmount,
                                              SUM(IF(status='delivered', total, 0)) AS TotalDeliveredAmount,
                                              SUM(IF(status='canceled', total, 0)) AS TotalCanceledAmount,
                                              COUNT(*) AS Total,
                                              SUM(IF(status='ordered', 1, 0)) AS TotalOrdered,
                                              SUM(IF(status='delivered', 1, 0)) AS TotalDelivered,
                                              SUM(IF(status='canceled', 1, 0)) AS TotalCanceled
                                          FROM orders");
    
        $monthlyTotals = Order::query()
            ->selectRaw("MONTH(created_at) AS month_number, SUM(total) AS total_amount,
                SUM(CASE WHEN status = 'ordered' THEN total ELSE 0 END) AS ordered_amount,
                SUM(CASE WHEN status = 'delivered' THEN total ELSE 0 END) AS delivered_amount,
                SUM(CASE WHEN status = 'canceled' THEN total ELSE 0 END) AS canceled_amount")
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->get()
            ->keyBy('month_number');

        // Always return twelve data points, including months with no orders.
        $monthlyDatas = collect(range(1, 12))->map(function ($month) use ($monthlyTotals) {
            $totals = $monthlyTotals->get($month);

            return (object) [
                'MonthNo' => $month,
                'MonthName' => Carbon::createFromDate(now()->year, $month, 1)->format('M'),
                'TotalAmount' => $totals->total_amount ?? 0,
                'TotalOrderedAmount' => $totals->ordered_amount ?? 0,
                'TotalDeliveredAmount' => $totals->delivered_amount ?? 0,
                'TotalCanceledAmount' => $totals->canceled_amount ?? 0,
            ];
        });
    
        $AmountM = implode(',', collect($monthlyDatas)->pluck('TotalAmount')->toArray());
        $orderedAmountM = implode(',', collect($monthlyDatas)->pluck('TotalOrderedAmount')->toArray());
        $DeliveredAmountM = implode(',', collect($monthlyDatas)->pluck('TotalDeliveredAmount')->toArray());
        $CanceledAmountM = implode(',', collect($monthlyDatas)->pluck('TotalCanceledAmount')->toArray());
    
        $TotalAmount = collect($monthlyDatas)->sum('TotalAmount');
        $TotalOrderedAmount = collect($monthlyDatas)->sum('TotalOrderedAmount');
        $TotalDeliveredAmount = collect($monthlyDatas)->sum('TotalDeliveredAmount');
        $TotalCanceledAmount = collect($monthlyDatas)->sum('TotalCanceledAmount');
    
        $customers = User::all(); 
        $loyaltyPoints = $customers->pluck('points')->toArray(); 
        $customerNames = $customers->pluck('name')->toArray(); 
        
        $totalLoyaltyPoints = $customers->sum('points');  
        $totalLoyaltyDiscount = Order::sum('discount_points'); 
        $totalCouponDiscount = Order::sum('discount'); // <-- ICI
    
        return view('admin.index', compact(
            'orders', 
            'dashboardDatas', 
            'AmountM', 
            'orderedAmountM', 
            'DeliveredAmountM', 
            'CanceledAmountM',
            'TotalAmount',
            'TotalOrderedAmount',
            'TotalDeliveredAmount',
            'TotalCanceledAmount',
            'totalLoyaltyDiscount',
            'totalCouponDiscount',     
            'totalLoyaltyPoints'
        ));
    }
    
    
    public function brands()
    {
        $brands = Brand::withCount('products')->orderBy('id', 'desc')->paginate(10);
    
        return view('admin.brands', compact('brands'));
    }
    


    public function add_brand()
    {
        return view('admin.brand-add');
       
    }

    public function brand_store(Request $request)
    {
        // Validation des champs
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:brands,slug',
            'image' => 'mimes:png,jpg,jpeg|max:2048',
        ]);

        
        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name);
        $image = $request->file('image');
        $file_extension = $request->file('image')->extension();
        $file_name = Carbon::now()->timestamp.'.'.$file_extension;
        $this->GenerateBrandThumbnailsImage($image, $file_name);
        $brand->image = $file_name;

        $brand->save();
        return redirect()->route('admin.brands')->with('status', 'Brand has been added successfully!');
    }


    public function brand_edit($id)
    {
        $brand = Brand::find($id);
        return view('admin.brand-edit' ,compact('brand'));
       
    }


    public function brand_update(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:brands,slug,'.$request->id,
            'image' => 'mimes:png,jpg,jpeg|max:2048',
        ]);
    
        
        $brand = Brand::find($request->id);
        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name);
    
        if ($request->hasFile('image')) {
            if(File::exists(public_path('uploads/brands').'/'.$brand->image))
            {
                File::delete(public_path('uploads/brands').'/'.$brand->image);
            }
            $image = $request->file('image');
            $file_extension = $request->file('image')->extension();
            $file_name = Carbon::now()->timestamp.'.'.$file_extension;
            $this->GenerateBrandThumbnailsImage($image, $file_name);
            $brand->image = $file_name;
        }
    
       
    
        $brand->save();
        return redirect()->route('admin.brands')->with('status', 'Brand has been updated successfully!');
    }
    
    public function GenerateBrandThumbnailsImage($image, $imageName)
    {

        $destinationPath = public_path('uploads/brands');
        $img = Image::read($image->path());
        $img->cover(124, 124,"top");

        $img->resize(124, 124, function ($constraint) {
            $constraint->aspectRatio();
        })->save($destinationPath . '/' . $imageName);


    }

    public function brand_delete($id)
    {
        $brand = Brand::find($id);
    
        if(File::exists(public_path('uploads/brands').'/'.$brand->image))
            {
                File::delete(public_path('uploads/brands').'/'.$brand->image);
            }
        // Supprimer la marque
        $brand->delete();
    
        return redirect()->route('admin.brands')->with('status', 'Brand has been deleted successfully!');
    }





    public function categories()
    {
        $categories = Category::withCount('products') // ajoute cette ligne
                        ->orderBy('id', 'desc')
                        ->paginate(10);
    
        return view('admin.categories', compact('categories'));
    }
    
    public function add_category()
    {
        return view('admin.category-add');
       
    }

    public function category_store(Request $request)
    {
        // Validation des champs
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:categories,slug',
            'image' => 'mimes:png,jpg,jpeg|max:2048',
        ]);

        
        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $image = $request->file('image');
        $file_extension = $request->file('image')->extension();
        $file_name = Carbon::now()->timestamp.'.'.$file_extension;
        $this->GenerateCategoryThumbnailsImage($image, $file_name);
        $category->image = $file_name;

        $category->save();
        return redirect()->route('admin.categories')->with('status', 'Category has been added successfully!');
    }
    public function GenerateCategoryThumbnailsImage($image, $imageName)
    {

        $destinationPath = public_path('uploads/categories');
        $img = Image::read($image->path());
        $img->cover(124, 124,"top");

        $img->resize(124, 124, function ($constraint) {
            $constraint->aspectRatio();
        })->save($destinationPath . '/' . $imageName);


    }

    
    public function category_edit($id)
    {
        $category = Category::find($id);
        return view('admin.category-edit' ,compact('category'));
       
    }


    public function category_update(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:categories,slug,'.$request->id,
            'image' => 'mimes:png,jpg,jpeg|max:2048',
        ]);
    
        
        $category = Category::find($request->id);
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
    
        if ($request->hasFile('image')) {
            if(File::exists(public_path('uploads/categories').'/'.$category->image))
            {
                File::delete(public_path('uploads/categories').'/'.$category->image);
            }
            $image = $request->file('image');
            $file_extension = $request->file('image')->extension();
            $file_name = Carbon::now()->timestamp.'.'.$file_extension;
            $this->GenerateCategoryThumbnailsImage($image, $file_name);
            $category->image = $file_name;
        }
    
       
    
        $category->save();
        return redirect()->route('admin.categories')->with('status', 'Category has been updated successfully!');
    }
        public function category_delete($id)
        {
            $category= Category::find($id);
        
            if(File::exists(public_path('uploads/categories').'/'.$category->image))
                {
                    File::delete(public_path('uploads/categories').'/'.$category->image);
                }
           
            $category->delete();
        
            return redirect()->route('admin.categories')->with('status', 'Category has been deleted successfully!');
        }

        public function products()
        {
            $products = Product::orderBy('id', 'desc')->paginate(10);
            return view('admin.products', compact('products'));
        }
        public function add_product()
        {
            $categories = Category::select('id','name')->orderBy('name')->get();
            $brands = Brand::select('id','name')->orderBy('name')->get();
            return view('admin.product-add' ,compact('categories', 'brands'));
           
        }



        public function product_store(Request $request)
    {
   
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:products,slug',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'regular_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'SKU' => 'required',
            'colors' => 'nullable|array',
            'colors.*' => 'string|max:30',
            'sizes' => 'nullable|array',
            'sizes.*' => 'string|max:10',
            'stock_status' => 'required',
            'quantity' => 'required|integer|min:0',
            'featured' => 'required|boolean', 
            'image' => 'required|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required',
            'brand_id' => 'required'
        ]);


        $product = new Product();
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->short_description = $request->short_description;
        $product->description = $request->description;
        $product->regular_price = $request->regular_price;
        $product->sale_price = $request->sale_price;
        $product->SKU = $request->SKU;
        $product->colors = implode(',', $request->input('colors', []));
        $product->color = $request->input('colors.0');
        $product->sizes = implode(',', $request->input('sizes', []));
        $product->stock_status = $request->stock_status;
        $product->quantity = $request->quantity;
        $product->featured = $request->featured ;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;


        $current_timestamp = Carbon::now()->timestamp;

        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $imageName = $current_timestamp .'.' .  $image->extension();  
            $this->GenerateProductThumbnailsImage($image, $imageName);
            $product->image = $imageName ;
        }

        $gallery_arr = array();  
        $gallery_images = "";
        $counter = 1;  
        
        
        if ($request->hasFile('images')) 
        {
            $allowedFileExtensions = ['jpg', 'png', 'jpeg']; 
            $files = $request->file('images');
        
            foreach($files as $file) 
            {
                $gextension = $file->getClientOriginalExtension(); 
                $gcheck = in_array($gextension, $allowedFileExtensions); 
        
                if ($gcheck) {
                    $gfileName = $current_timestamp . "-" . $counter . "." . $gextension;
                    $this->GenerateProductThumbnailsImage($file, $gfileName);
                    array_push($gallery_arr, $gfileName); 
                    $counter= $counter + 1; 
                }
            }

            $gallery_images = implode(',', $gallery_arr); 
        }
        $product->images = $gallery_images;
        $product->save();
        return redirect()->route('admin.products')->with('status', 'Product has been added successfully!');
    }



        public function GenerateProductThumbnailsImage($image, $imageName)
        {

            $destinationPathThumbnail = public_path('uploads/products/thumbnails');
            $destinationPath = public_path('uploads/products');
            $img = Image::read($image->path());
            $img->cover(540, 689,"top");

            $img->resize(540, 689, function($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath . '/' . $imageName);
    
    
            $img->resize(104, 104, function($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPathThumbnail . '/' . $imageName);
        }

        
    public function product_edit($id)
    {
        $product = Product::find($id);
        $categories = Category::select('id','name')->orderBy('name')->get();
        $brands = Brand::select('id','name')->orderBy('name')->get();
        return view('admin.product-edit' ,compact('product' , 'categories', 'brands'));
       
    }



    
    public function product_update(Request $request)
    {
   
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:products,slug,'.$request->id,
            'short_description' => 'required|string',
            'description' => 'required|string',
            'regular_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'SKU' => 'required',
            'colors' => 'nullable|array',
            'colors.*' => 'string|max:30',
            'sizes' => 'nullable|array',
            'sizes.*' => 'string|max:10',
            'stock_status' => 'required',
            'quantity' => 'required|integer|min:0',
            'featured' => 'nullable|boolean', 
            'image' => 'mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required',
            'brand_id' => 'required'
        ]);

        
     
        $product = Product::find($request->id);
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->short_description = $request->short_description;
        $product->description = $request->description;
        $product->regular_price = $request->regular_price;
        $product->sale_price = $request->sale_price;
        $product->SKU = $request->SKU;
        $product->colors = implode(',', $request->input('colors', []));
        $product->color = $request->input('colors.0');
        $product->sizes = implode(',', $request->input('sizes', []));
        $product->stock_status = $request->stock_status;
        $product->quantity = $request->quantity;
        $product->featured = $request->featured ?? false;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;


        $current_timestamp = Carbon::now()->timestamp;

        if ($request->hasFile('image'))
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
            $imageName = $current_timestamp .'.' .  $image->extension();  
            $this->GenerateProductThumbnailsImage($image, $imageName);
            $product->image = $imageName ;
        }

        $gallery_arr = array();  
        $gallery_images = "";
        $counter = 1;  
        
        
        if ($request->hasFile('images')) {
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
            $allowedFileExtensions = ['jpg', 'png', 'jpeg']; 
            $files = $request->file('images');
        
            foreach ($files as $file) 
            {
                $gextension = $file->getClientOriginalExtension(); 
                $gcheck = in_array($gextension, $allowedFileExtensions); 
        
                if ($gcheck)
                {
                    $gfileName = $current_timestamp . "-" . $counter . "." . $gextension;
                    $this->GenerateProductThumbnailsImage($file, $gfileName);
                    array_push($gallery_arr, $gfileName); 
                    $counter = $counter + 1; 
                }
            }
        
            $gallery_images = implode(',', $gallery_arr); 
            $product->images = $gallery_images;
          

        }
        $product->save();
        return redirect()->route('admin.products')->with('status', 'Product has been updated successfully!');
    }


    public function product_delete($id)
    {
        $product= Product::find($id);
        if(File::exists(public_path('uploads/products').'/'.$product->image))
        {
            File::delete(public_path('uploads/products').'/'.$product->image);
        }

        if(File::exists(public_path('uploads/products/thumbnails').'/'.$product->image))
        {
            File::delete(public_path('uploads/products/thumbnails').'/'.$product->image);
        }

        foreach(explode(',',$product->images) as $ofile){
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
        $coupons = Coupon::orderBy('expiry_date', 'desc')->paginate(12);
        return view('admin.coupons', compact('coupons'));
    }
    

    public function add_coupon()
    {
        return view('admin.coupon-add');
       
    }


    
    public function coupon_store(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'cart_value' => 'required|numeric|min:0',
            'expiry_date' => 'required|date|after_or_equal:today',
        ]);

        $coupon = new Coupon();
        $coupon->code = strtoupper($request->code); // pour garder les codes en majuscules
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
        return view('admin.coupon-edit' ,compact('coupon'));
    
    }


    
    public function coupon_update(Request $request)
    {

        $request->validate([
            'code' => 'required',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'cart_value' => 'required|numeric|min:0',
            'expiry_date' => 'required|date|after_or_equal:today',
        ]);
        $coupon = Coupon::find($request->id);
        $coupon->code = strtoupper($request->code);
        $coupon->type = $request->type;
        $coupon->value = $request->value;
        $coupon->cart_value = $request->cart_value;
        $coupon->expiry_date = $request->expiry_date;
        $coupon->save();

        return redirect()->route('admin.coupons')->with('status', 'Coupon has been updated successfully!');
    }





    public function coupon_delete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->back()->with('status', 'Coupon has been deleted successfully!');
    }




    public function orders()
    {
        $orders = Order::orderBy('created_at', 'desc')->paginate(12);
        return view('admin.orders', compact('orders'));
    }


    public function order_details($order_id)
    {
        $order = Order::find($order_id);
        $orderItems = OrderItem::where('order_id', $order_id)->orderBy('id')->paginate(12);
        $transaction = Transaction::where('order_id', $order_id)->first();
        return view('admin.orders-details', compact('order','orderItems','transaction'));
    }

    public function update_order_status(Request $request)
    {
        $order = Order::find($request->order_id);
        $order->status = $request->order_status;

        if ($request->order_status == 'delivered') {
            $order->delivered_date = Carbon::now();
        } elseif ($request->order_status == 'canceled') {
            $order->canceled_date = Carbon::now();
        }

        $order->save();

        if ($request->order_status == 'delivered') {
            $transaction = Transaction::where('order_id', $request->order_id)->first();
            $transaction->status = 'approved';
            $transaction->save();
        }

        return back()->with('status', 'Status changed successfully!');
    }


    public function slides()
    {
        $slides = Slide::orderBy('id', 'desc')->paginate(12);
        return view('admin.slides', compact('slides'));
    }

    public function add_slide()
    {
        return view('admin.slide-add');
       
    }
    public function slide_store(Request $request)
    {
        $request->validate([
            'tagline' => 'required',
            'title' => 'required',
            'subtitle' => 'required',
            'link' => 'required',
            'status' => 'required',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
        ]);

        $slide = new Slide();
        $slide->tagline = $request->tagline;
        $slide->title = $request->title;
        $slide->subtitle = $request->subtitle;
        $slide->link = $request->link;
        $slide->status = $request->status;

        $image = $request->file('image');
        $file_extension = $request->file('image')->extension();
        $file_name = Carbon::now()->timestamp . '.' . $file_extension;

        $this->GenerateSlideThumbnailsImage($image, $file_name);

        $slide->image = $file_name;
        $slide->save();
        return redirect()->route('admin.slides')->with('status', 'Slide has been added successfully!');
    }

    public function GenerateSlideThumbnailsImage($image, $imageName)
    {
        $destinationPath = public_path('uploads/slides');
        $img = Image::read($image->path());

        $img->cover(400, 690, "top");
        $img->resize(400, 690, function($constraint) {
            $constraint->aspectRatio();
        })->save($destinationPath . '/' . $imageName);
    }
    public function slide_edit($id)
    {
        $slide = Slide::find($id);
        return view('admin.slide-edit' ,compact('slide'));
    
    }

    public function slide_update(Request $request)
    {
        $request->validate([
            'tagline' => 'required',
            'title' => 'required',
            'subtitle' => 'required',
            'link' => 'required',
            'status' => 'required',
            'image' => 'mimes:png,jpg,jpeg|max:2048'
        ]);

        $slide = Slide::find($request->id);
        $slide->tagline = $request->tagline;
        $slide->title = $request->title;
        $slide->subtitle = $request->subtitle;
        $slide->link = $request->link;
        $slide->status = $request->status;

        if ($request->hasFile('image')) {
            if (File::exists(public_path('uploads/slides') . '/' . $slide->image)) {
                File::delete(public_path('uploads/slides') . '/' . $slide->image);
            }

            $image = $request->file('image');
            $file_extension = $request->file('image')->extension();
            $file_name = Carbon::now()->timestamp . '.' . $file_extension;

            $this->GenerateSlideThumbnailsImage($image, $file_name);

            $slide->image = $file_name;
        }

        $slide->save();
        return redirect()->route('admin.slides')->with('status', 'Slide has been updated successfully!');
    }

    public function slide_delete($id)
    {
        $slide = Slide::find($id);

        if (File::exists(public_path('uploads/slides') . '/' . $slide->image)) {
            File::delete(public_path('uploads/slides') . '/' . $slide->image);
        }

        $slide->delete();

        return redirect()->route('admin.slides')->with('status', 'Slide deleted successfully!');
    }

    public function contacts()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.contacts',compact('contacts'));
    }

    public function contact_delete($id)
    {
        $contact = Contact::find($id);
        $contact->delete();

        return redirect()
            ->route('admin.contacts')
            ->with('status', 'Contact deleted successfully!');
    }





    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $results = Product::where('name', 'LIKE', "%{$query}%")
                        ->take(8)
                        ->get();

        return response()->json($results);
    }







 

    public function predictSales()
    {
        // Récupération des ventes totales par produit
        $sales = OrderItem::selectRaw('product_id, SUM(quantity) as total_sales')
            ->groupBy('product_id')
            ->get();
    
        // Ajouter le nom du produit et les prédictions (+10%)
        $predictions = $sales->map(function ($sale) {
            $product = Product::find($sale->product_id);
            $sale->product_name = $product ? $product->name : 'Inconnu';
            $sale->predicted_sales = round($sale->total_sales * 1.1);
            return $sale;
        });
        $total_orders = Order::count(); 
        $total_actual_sales = $sales->sum('total_sales');
        $total_predicted_sales = $predictions->sum('predicted_sales');
    
        return view('admin.analytics', compact('sales', 'predictions', 'total_actual_sales', 'total_predicted_sales','total_orders'));
    }
    
    
    

    public function exportPDF($order_id)
    {
        $order = Order::findOrFail($order_id);
        $orderItems = $order->orderItems;
        $transaction = $order->transaction;

        $pdf = Pdf::loadView('admin.pdf', compact('order', 'orderItems', 'transaction'))->setPaper('a4');

        return $pdf->download('commande-'.$order->id.'.pdf');
    }


        
    public function generateSalesReport()
    {
        // Récupérer les ventes réelles
        $sales = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                DB::raw('SUM(order_items.quantity) as total_sales')
            )
            ->groupBy('products.id', 'products.name')
            ->get();
    
        // Calculer les prédictions à la volée (+10%)
        $report = $sales->map(function ($sale) {
            return [
                'product_id' => $sale->product_id,
                'product_name' => $sale->product_name,
                'total_sales' => $sale->total_sales,
                'predicted_sales' => round($sale->total_sales * 1.1),
            ];
        });
    
        // Génération du PDF
        $pdf = Pdf::loadView('admin.rapport', ['report' => $report])->setPaper('a4');
    
        return $pdf->download('sales_report.pdf');
    }
    




    









}

