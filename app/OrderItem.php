<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $primaryKey = 'order_items_id';

    protected $fillable = [
        'orders_id',
        'products_id',
        'quantity',
        'price'
    ];

    public function order() {
        return $this->belongsTo(Order::class, 'orders_id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'products_id');
    }
}