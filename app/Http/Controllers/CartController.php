<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Surfsidemedia\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use App\Models\Coupon;
use App\Models\Address;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Transaction;


class CartController extends Controller
{
    //

    public function index()
    {
        $items = Cart::instance('cart')->content();
        return view('cart', compact('items'));

    }

    public function add_to_cart(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $availableSizes = array_filter(array_map('trim', explode(',', $product->sizes ?? '')));
        $availableColors = array_filter(array_map('trim', explode(',', $product->colors ?: $product->color ?: '')));

        $request->validate([
            'quantity' => 'required|integer|min:1',
            'size' => $availableSizes ? 'required|in:' . implode(',', $availableSizes) : 'nullable',
            'color' => $availableColors ? 'required|in:' . implode(',', $availableColors) : 'nullable',
        ]);

        $options = array_filter([
            'Color' => $request->input('color'),
            'Size' => $request->input('size'),
        ]);
        $price = $product->sale_price ?: $product->regular_price;

        Cart::instance('cart')->add($product->id, $product->name, $request->quantity, $price, $options)
            ->associate('App\Models\Product');
        return redirect()->back();

    }
    public function increase_cart_quantity($rowId)
    {
        $product = Cart::instance('cart')->get($rowId);
        $qty = $product->qty + 1;
        Cart::instance('cart')->update($rowId,$qty);
        return redirect()->back();

    }
    public function decrease_cart_quantity($rowId)
    {
        $product = Cart::instance('cart')->get($rowId);
        $qty = $product->qty - 1;
        Cart::instance('cart')->update($rowId,$qty);
        return redirect()->back();

    }
    public function remove_item($rowId){
        Cart::instance('cart')->remove($rowId);
        return redirect()->back();

    }

    public function empty_cart(){
        Cart::instance('cart')->destroy();
        return redirect()->back();

    }
    
    public function apply_coupon_code(Request $request)
    {
        $coupon_code = $request->coupon_code;
    
        if (isset($coupon_code)) {
            $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
            
            $coupon = Coupon::where('code', $coupon_code)
                ->where('expiry_date', '>=', Carbon::today())
                ->where('cart_value', '<=', $subtotal)
                ->first();
    
            if (!$coupon) {
                return redirect()->back()->with('error', 'Invalid coupon code !');
            } else {
                Session::put('coupon', [
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'value' => $coupon->value,
                    'cart_value' => $coupon->cart_value
                ]);
                $this->calculateDiscount();
                return redirect()->back()->with('success', 'Coupon has been applied !');
            }
        } else {
            return redirect()->back()->with('error', 'Invalid coupon code !');
        }
    }
    

    public function calculateDiscount()
    {
        $discount = 0;
        $discountPoints = Session::get('discount_points', 0);
    
        if (Session::has('coupon')) {
            if (Session::get('coupon')['type'] == 'fixed') {
                $discount = Session::get('coupon')['value'];
            } else {
                $discount = (Cart::instance('cart')->subtotal() * Session::get('coupon')['value']) / 100;
            }
        }
    
        $subtotal = (float) str_replace(',', '', Cart::instance('cart')->subtotal());
        $subtotalAfterDiscount = $subtotal - $discount - $discountPoints;
        $taxAfterDiscount = ($subtotalAfterDiscount * config('cart.tax')) / 100;
        $totalAfterDiscount = $subtotalAfterDiscount + $taxAfterDiscount;
    
        Session::put('discounts', [
            'discount' => number_format(floatval($discount), 2, '.', ''),
            'discount_points' => number_format(floatval($discountPoints), 2, '.', ''),
            'subtotal' => number_format(floatval($subtotalAfterDiscount), 2, '.', ''),
            'tax' => number_format(floatval($taxAfterDiscount), 2, '.', ''),
            'total' => number_format(floatval($totalAfterDiscount), 2, '.', ''),
        ]);
    }
    

    public function remove_coupon_code()
    {
        Session::forget('coupon');
        Session::forget('discounts');
        return redirect()->back()->with('success', 'Coupon has been removed!');
    }

    public function checkout()
    {

        if(!Auth::check())
        {
             return redirect()->route('login');
        }

        $address = Address::where('user_id',Auth::user()->id)->where('isdefault',1)->first();
        
        foreach (Cart::instance('cart')->content() as $item) {
            $product = Product::find($item->id);
    
            
            if (!$product) {
                return back()->with('error_stock', "Product with ID {$item->id} not found.");
            }
    
           
            if ($item->qty > $product->quantity) {
                return back()->with('error_stock', "The requested quantity for product '{$product->name}' exceeds the available stock ({$product->quantity}).");
            }
        }

    
        // Proceed to the checkout view with the address
        return view('checkout', compact('address'));
    }
    

    public function place_an_order(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->id;
    
        // Récupération de l'adresse par défaut de l'utilisateur
        $address = Address::where('user_id', $user_id)->where('isdefault', true)->first();
    
        if (!$address) {
            $request->validate([
                'name' => 'required|max:100',
                'phone' => 'required|numeric|digits:8',
                'zip' => 'required|numeric|digits:4',
                'state' => 'required',
                'city' => 'required',
                'address' => 'required',
                'locality' => 'required',
                'landmark' => 'required',
            ]);
    
            $address = new Address();
            $address->fill($request->only(['name', 'phone', 'zip', 'state', 'city', 'address', 'locality', 'landmark']));
            $address->country = 'Tunisia';
            $address->user_id = $user_id;
            $address->isdefault = true;
            $address->save();
        }
    
       

    
        // Calcul des montants pour la commande
        $this->setAmountForCheckout();
        $checkoutData = Session::get('checkout', []);
        $subtotal = isset($checkoutData['subtotal']) ? floatval(str_replace(',', '', $checkoutData['subtotal'])) : 0;
        $tax = isset($checkoutData['tax']) ? floatval(str_replace(',', '', $checkoutData['tax'])) : 0;
        $totalAmount = isset($checkoutData['total']) ? floatval(str_replace(',', '', $checkoutData['total'])) : 0;
    
        $discountData = Session::get('discounts', []);
        $discount = isset($discountData['discount']) ? floatval($discountData['discount']) : 0;
    
        $discountPoints = Session::get('discount_points', 0);
        $finalTotal = max($totalAmount - $discountPoints, 0);
    
        // Création de la commande
        $order = new Order();
        $order->fill([
            'user_id' => $user_id,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $finalTotal,
            'discount_points' => $discountPoints
        ]);
        $order->fill($address->toArray());
        $order->save();
    
        // Gestion des points de fidélité
        $pointsEarned = floor($finalTotal / 10);
        $user->points += $pointsEarned;
        $user->save();
    
        // Enregistrement des produits commandés et mise à jour du stock
        foreach (Cart::instance('cart')->content() as $item) {
            OrderItem::create([
                'product_id' => $item->id,
                'order_id' => $order->id,
                'price' => $item->price,
                'quantity' => $item->qty,
                'options' => json_encode($item->options->toArray()),
            ]);
    
            $product = Product::find($item->id);
            if ($product) {
                $product->quantity -= $item->qty;
                if ($product->quantity <= 0) {
                    $product->quantity = 0;
                    $product->stock_status = 'outofstock';
                }
                $product->save();
            }
        }
    
        // Création de la transaction
        if ($request->mode == "cod") {
            Transaction::create([
                'user_id' => $user_id,
                'order_id' => $order->id,
                'mode' => $request->mode,
                'status' => "pending"
            ]);
        }
    
        // Nettoyage du panier
        Cart::instance('cart')->destroy();
        Session::forget(['checkout', 'coupon', 'discount_points', 'discounts', 'points_applied']);
        Session::put('order_id', $order->id);
    
        return redirect()->route('cart.order.confirmation');
    }
    
    

    

public function setAmountForCheckout()
{
    // Vérifie si le panier est vide
    if (Cart::instance('cart')->count() <= 0) {
        Session::forget('checkout');
        return;
    }

    // Initialisation des montants
    $discount = 0;
    $discount_points = 0;
    $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
    $tax = floatval(str_replace(',', '', Cart::instance('cart')->tax()));
    $total = floatval(str_replace(',', '', Cart::instance('cart')->total()));

    // Si un coupon est appliqué
    if (Session::has('coupon') && Session::has('discounts')) {
        $discounts = Session::get('discounts');
        $discount = $discounts['discount'];
        $subtotal = $discounts['subtotal'];
        $tax = $discounts['tax'];
        $total = $discounts['total'];
    }

    // Si une réduction par points est aussi appliquée
    if (Session::has('discount_points')) {
        $discount_points = Session::get('discount_points');
        $total = max(0, $total - $discount_points); // total ne doit pas devenir négatif
    }

    // Stockage des valeurs en session
    Session::put('checkout', [
        'discount'        => $discount,
        'discount_points' => $discount_points,
        'subtotal'        => $subtotal,
        'tax'             => $tax,
        'total'           => $total,
    ]);
}

    


    public function order_confirmation()
    {
        if (Session::has('order_id')) {
            $order = Order::find(Session::get('order_id'));
            return view('order-confirmation', compact('order'));
        }
        return redirect()->route('cart.index');
    }

    public function applyLoyaltyPoints(Request $request)
{
    $user = Auth::user();
    $pointsToUse = intval($request->input('points_to_use'));

    if ($pointsToUse < 100 || $pointsToUse > $user->points) {
        return redirect()->back()->with('err', 'Invalid number of points.');
    }

    $discountPoints = floor($pointsToUse / 100) * 10;
    $usedPoints = floor($pointsToUse / 100) * 100;

    if ($discountPoints <= 0) {
        return redirect()->back()->with('err', 'You must use at least 100 points.');
    }

    $discountCoupon = 0;

    if (Session::has('coupon')) {
        $coupon = Session::get('coupon');

        // ✅ S’assurer que c’est bien un tableau
        if (is_object($coupon)) {
            $coupon = (array) $coupon;
        }

        if (isset($coupon['type']) && isset($coupon['value'])) {
            $subtotalRaw = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));

            $discountCoupon = $coupon['type'] === 'fixed'
                ? $coupon['value']
                : ($subtotalRaw * $coupon['value']) / 100;
        }
    }

    $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
    $subtotalAfterDiscount = $subtotal - $discountCoupon - $discountPoints;
    $tax = $subtotalAfterDiscount * (config('cart.tax') / 100);
    $total = $subtotalAfterDiscount + $tax;

    if (Session::has('coupon')) {
        Session::put('coupon', array_merge(Session::get('coupon'), [
            'discount' => number_format($discountCoupon, 2, '.', ''),
            'subtotal' => number_format($subtotalAfterDiscount, 2, '.', ''),
            'tax' => number_format($tax, 2, '.', ''),
            'total' => number_format($total, 2, '.', ''),
        ]));
    }

    Session::put('discount_points', $discountPoints);

    $user->points -= $usedPoints;
    $user->save();

    Session::put('points_applied', $usedPoints);

    $this->calculateDiscount(); // 🔥 Met à jour la session 'discounts'

    return redirect()->back()->with('succ', "You used $usedPoints points for a $discountPoints TND discount.");
}



    public function removeLoyaltyPoints(Request $request)
    {
        // Vérifier si des points sont appliqués
        if (Session::has('points_applied')) {
            $user = Auth::user();
            $pointsToRestore = Session::get('points_applied');
    
            // Restaurer les points à l'utilisateur
            $user->points += $pointsToRestore;
            $user->save();
    
            // Supprimer les points appliqués de la session
            Session::forget('points_applied');
            Session::forget('discount_points');  // Supprimer aussi 'discount_points'
    
            // Recalculer le montant après suppression des points de fidélité
            $this->calculateDiscount(); // Recalcule la réduction sans les points
    
            // Optionnel : supprimer la réduction du total si nécessaire
            Session::put('discount_points', 0); // S'assurer que discount_points est remis à zéro
    
            return redirect()->back()->with('succ', 'Loyalty points removed successfully.');
        }
    
        return redirect()->back()->with('err', 'No points were applied.');
    }
    

}
