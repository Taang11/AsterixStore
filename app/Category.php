<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $primaryKey = 'categories_id';

    protected $fillable = ['name'];

    public function products() {
        return $this->hasMany(Product::class, 'categories_id');
    }
}