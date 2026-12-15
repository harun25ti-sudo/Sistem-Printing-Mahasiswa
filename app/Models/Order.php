<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'payment_uploaded_at' => 'datetime',
        'buyer_confirmed_at' => 'datetime',
    ];
}
