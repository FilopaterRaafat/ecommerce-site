<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    #[Scope]
    public function active($query)
    {
        return $query->where('is_active', true);
    }
    public function cartItems()
    {
        return $this->hasMany(cartItem::class);
    }
    public function orderitems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function getImageAttribute($value)
    {
        if (str_starts_with($value, 'http')) {
            return $value;
        }
        return asset("storage/{$value}");
    }
}
