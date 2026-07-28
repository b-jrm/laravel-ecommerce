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
        Schema::create('kardex', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('kardex_id');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('product_id')->on('products')->noActionOnUpdate();
            $table->unsignedBigInteger('section_id');
            $table->foreign('section_id')->references('section_id')->on('sections')->noActionOnUpdate();
            $table->integer('quantity');
            $table->boolean('add')->nullable();
            $table->float('price_by_unit', 11, 2);
            $table->tinyInteger('active')->default(1);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kardex');
    }
};
