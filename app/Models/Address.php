<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',       // Associe l'adresse à un utilisateur (si nécessaire)
        'name',          // Ajoute 'name' à la propriété fillable
        'phone',
        'locality',
        'address',
        'city',
        'state',
        'country',
        'landmark',
        'zip',
        'type',
        'is_shipping_different', // Si tu as ce champ
        
    ];

}
