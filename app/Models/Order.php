<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'shipping_address',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'stripe_session_id',
        'payment_payment_id'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function orderitems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
