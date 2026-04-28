<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $primaryKey = 'addresses_id';

    protected $fillable = [
        'user_id',
        'province',
        'city',
        'district',
        'detail_address'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orders() {
        return $this->hasMany(Order::class, 'addresses_id');
    }
}