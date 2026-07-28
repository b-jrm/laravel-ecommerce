<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders_items_providers', function (Blueprint $table) {
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('order_item_provider_id');
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('order_id')->on('orders')->noActionOnUpdate();
            $table->unsignedBigInteger('provider_id');
            $table->foreign('provider_id')->references('provider_id')->on('providers')->noActionOnUpdate();
            $table->string('product_legado_id');
            $table->string('name');
            $table->string('sku');
            $table->string('upc');
            $table->integer('type')->default(0);
            $table->integer('quantity');
            $table->float("price", 11, 2);
            $table->float("tax", 11, 2)->default(0);
            $table->float("subtotal", 11, 2);
            $table->float("shipping", 11, 2)->default(0);
            $table->float("discount", 11, 2)->default(0);
            $table->float("total", 11, 2);
            $table->string('image')->nullable();
            $table->tinyInteger('active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_items_providers');
    }
};
