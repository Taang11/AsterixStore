<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ================= ROOT =================
Route::get('/', function () {
    return redirect('/products');
});

Route::get('/init', function () {
    if (\App\User::count() == 0) {
        \App\User::create([
            'name' => 'Guest User',
            'email' => 'guest@example.com',
            'password' => bcrypt('password')
        ]);
    }
    return 'Init success. User 1 created.';
});

// ================= RESOURCE =================
Route::resource('categories', 'CategoryController');
Route::resource('products', 'ProductController');

Route::resource('addresses', 'AddressController');
Route::resource('carts', 'CartController')->except(['create', 'edit']);
Route::resource('cart_items', 'CartItemController');
Route::resource('orders', 'OrderController')->except(['create', 'edit']);
Route::resource('payments', 'PaymentController')->except(['create', 'edit']);

// ================= CUSTOM =================
Route::post('/checkout', 'OrderController@checkout')->name('checkout');
Route::post('/pay/{id}', 'PaymentController@pay')->name('pay');

// ================= API =================
Route::prefix('api')->group(function () {
    Route::get('/provinces', 'AddressController@getProvinces');
    Route::get('/cities/{id}', 'AddressController@getCities');
    Route::get('/districts/{id}', 'AddressController@getDistricts');
    Route::get('/villages/{id}', 'AddressController@getVillages');
});