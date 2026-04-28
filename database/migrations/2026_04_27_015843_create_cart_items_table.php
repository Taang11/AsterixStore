<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cart_items', function (Blueprint $table) {
    $table->increments('cart_items_id');

    $table->unsignedInteger('carts_id');
    $table->foreign('carts_id')
          ->references('carts_id')
          ->on('carts')
          ->onDelete('cascade');

    $table->unsignedInteger('products_id');
    $table->foreign('products_id')
          ->references('products_id')
          ->on('products')
          ->onDelete('cascade');

    $table->integer('quantity');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cart_items');
    }
}
