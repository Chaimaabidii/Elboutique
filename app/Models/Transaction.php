<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'order_id',      // si tu as une relation avec Order
        'user_id',       // Ajoute ici user_id
        'amount',        // exemple d'autres champs
        'status',
        'payment_method',
        'transaction_id',
        'payment_status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
