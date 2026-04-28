<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('products', function (Blueprint $table) {
    $table->increments('products_id');
    $table->string('name');
    $table->text('description')->nullable();
    $table->integer('price');
    $table->integer('stock');

    $table->unsignedInteger('categories_id');
    $table->foreign('categories_id')
          ->references('categories_id')
          ->on('categories')
          ->onDelete('cascade');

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
        Schema::dropIfExists('products');
    }
}
