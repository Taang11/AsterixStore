<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'products_id';

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'categories_id',
        'image'
    ];

    public function category() {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    public function orderItems() {
        return $this->hasMany(OrderItem::class, 'products_id');
    }

    public function cartItems() {
        return $this->hasMany(CartItem::class, 'products_id');
    }
}