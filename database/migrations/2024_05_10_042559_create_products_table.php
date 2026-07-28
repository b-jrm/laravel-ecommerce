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
        Schema::create('products', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('product_id');
            $table->string('name');
            $table->string('sku');
            $table->string('upc');
            $table->integer('type')->default(0);
            $table->unsignedBigInteger('measure_id');
            $table->foreign('measure_id')->references('measure_id')->on('measures')->noActionOnUpdate();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('category_id')->on('categories')->noActionOnUpdate();
            $table->text("description");
            $table->integer("units");
            $table->float("width", 8);
            $table->float("height", 8);
            $table->float("long", 8);
            $table->float("weight", 8);
            $table->float("price", 11);
            $table->enum('tax',[0,1])->default(0); // 0 => Sin impuesto, 1 => Con impuesto
            $table->string('images')->nullable();
            $table->tinyInteger('active')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
