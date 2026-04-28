<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
    $table->increments('order_items_id');

    $table->unsignedInteger('orders_id');
    $table->foreign('orders_id')
          ->references('orders_id')
          ->on('orders')
          ->onDelete('cascade');

    $table->unsignedInteger('products_id');
    $table->foreign('products_id')
          ->references('products_id')
          ->on('products')
          ->onDelete('cascade');

    $table->integer('quantity');
    $table->integer('price');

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
        Schema::dropIfExists('order_items');
    }
}
