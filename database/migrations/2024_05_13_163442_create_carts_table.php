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
        Schema::create('carts', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('cart_id');
            $table->string('bridge'); // Column token
            $table->timestamp('confirm')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('user_id')->on('users')->noActionOnUpdate();
            $table->unsignedBigInteger('bill_address_id')->nullable();
            $table->foreign('bill_address_id')->references('address_id')->on('addresses')->noActionOnUpdate();
            $table->unsignedBigInteger('ship_address_id')->nullable();
            $table->foreign('ship_address_id')->references('address_id')->on('addresses')->noActionOnUpdate();
            $table->unsignedBigInteger('payment_method_id')->nullable();
            $table->foreign('payment_method_id')->references('payment_method_id')->on('payments_methods')->noActionOnUpdate();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
