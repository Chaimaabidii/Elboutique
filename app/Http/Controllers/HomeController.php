<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Slide;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Category;
use App\Models\Contact;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        $slides = Slide::where('status', 1)->get()->take(3);
        $categories = Category::orderBy('name')->get();
        $sproducts = Product::whereNotNull('sale_price')->where('sale_price','<>','')->inRandomOrder()->take(8)->get();
        $fproducts = Product::where('featured', 1)->take(8)->get();
    
        $recommended_products = collect(); // par défaut une collection vide
    
        if (auth()->check()) {
            $user_id = auth()->id();
    
            // commandes du client
            $customer_orders = Order::where('user_id', $user_id)->pluck('id');
    
            // produits déjà achetés
            $purchased_products = OrderItem::whereIn('order_id', $customer_orders)->pluck('product_id');
    
            // produits recommandés
            $recommended_products = OrderItem::whereNotIn('product_id', $purchased_products)
                ->selectRaw('product_id, COUNT(*) as popularity')
                ->groupBy('product_id')
                ->orderByDesc('popularity')
                ->take(5)
                ->with('product')
                ->get();
        }
      

    
        return view('index', compact(
            'slides',
            'categories',
            'sproducts',
            'fproducts',
            'recommended_products' 
        ));
    }
    

    public function contact()
    {
        return view('contact');
    }

    public function contact_store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits:8',
            'comment' => 'required'
        ]);

        $contact = new Contact();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->comment = $request->comment;
        $contact->save();

        return redirect()->back()->with('success', 'Your message has been sent successfully');
    }


    public function about()
    {
        return view('about');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $results = Product::where('name', 'LIKE', "%{$query}%")
                        ->take(8)
                        ->get();

        return response()->json($results);
    }

   
    


    
}
