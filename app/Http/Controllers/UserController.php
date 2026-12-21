<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Notifications\LoyaltyReward;
use Illuminate\Support\Facades\Mail;


use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function index()
    {
        return view('user.index');
    }

        public function orders()
        {
            $user = Auth::user(); // récupérer l'utilisateur connecté
            $orders = Order::where('user_id', $user->id)
                        ->orderBy('created_at', 'DESC')
                        ->paginate(10);
        
            $points = $user->points; // ou tout autre champ représentant les points
        
            return view('user.orders', compact('orders', 'points'));
        }
    
    public function order_details($order_id)
    {
        $order = Order::where('user_id', Auth::user()->id)
                      ->where('id', $order_id)
                      ->first();
        if($order)
        {
        $orderItems = OrderItem::where('order_id', $order->id)
                      ->orderBy('id')
                      ->paginate(12);

        $transaction = Transaction::where('order_id', $order_id)->first();
        return view('user.order_details', compact('order','orderItems','transaction'));
        }
        else{

            return redirect()->route('login');
        }
    }
    public function order_cancel(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer'],
        ]);

        $order = Order::whereKey($validated['order_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== 'ordered') {
            return back()->with('error', 'Only orders awaiting fulfilment can be cancelled.');
        }

        $order->status = 'canceled';
        $order->canceled_date = Carbon::now();
        $order->save();

        return back()->with('status', 'Order has been cancelled successfully!');
    }




    public function checkLoyaltyPoints(User $user)
    {
        if ($user->points >= 500) {
            $user->notify(new LoyaltyReward($user));
            
            Mail::raw('Congratulations! You have reached 500 loyalty points...', function ($message) use ($user) {
                $message->to($user->email)->subject('Loyalty Reward');
            });
    
            return response()->json(['message' => 'Reward notification sent']);
        }
    
        return response()->json(['message' => 'Not enough points']);
    }

    


   


}
