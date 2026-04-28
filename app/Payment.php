<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $primaryKey = 'payments_id';

    protected $fillable = [
        'orders_id',
        'method',
        'status'
    ];

    public function order() {
        return $this->belongsTo(Order::class, 'orders_id');
    }
}