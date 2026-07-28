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
        Schema::create('orders_items_discounts', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('order_item_discount_id');
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->foreign('order_item_id')->references('order_item_id')->on('orders_items')->noActionOnUpdate();
            $table->unsignedBigInteger('discount_id')->nullable();
            $table->foreign('discount_id')->references('discount_id')->on('discounts')->noActionOnUpdate();
            $table->tinyInteger('active')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_items_discounts');
    }
};
