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
        Schema::create('orders', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('order_id');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->noActionOnUpdate();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('payment_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('packed_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->string('bill_firstname');
            $table->string('bill_lastname');
            $table->string('bill_typedocument');
            $table->string('bill_numberdocument');
            $table->string('bill_address');
            $table->string('bill_country');
            $table->string('bill_state');
            $table->string('bill_city');
            $table->string('bill_location');
            $table->string('bill_phone');
            $table->string('ship_firstname');
            $table->string('ship_lastname');
            $table->string('ship_address');
            $table->string('ship_country');
            $table->string('ship_state');
            $table->string('ship_city');
            $table->string('ship_location');
            $table->string('ship_phone');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
