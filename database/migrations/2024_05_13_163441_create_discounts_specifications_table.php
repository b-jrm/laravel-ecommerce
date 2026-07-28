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
        Schema::create('discounts_specifications', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('discount_specification_id');
            $table->unsignedBigInteger('discount_id')->nullable();
            $table->foreign('discount_id')->references('discount_id')->on('discounts')->noActionOnUpdate();
            $table->unsignedBigInteger('specification_id')->nullable();
            $table->foreign('specification_id')->references('specification_id')->on('specifications')->noActionOnUpdate();
            $table->tinyInteger('active')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts_specifications');
    }
};
