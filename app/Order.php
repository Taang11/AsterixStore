<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'orders_id';

    protected $fillable = [
        'user_id',
        'addresses_id',
        'total_price',
        'status'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items() {
        return $this->hasMany(OrderItem::class, 'orders_id');
    }

    public function payment() {
        return $this->hasOne(Payment::class, 'orders_id');
    }

    public function address() {
        return $this->belongsTo(Address::class, 'addresses_id');
    }
}