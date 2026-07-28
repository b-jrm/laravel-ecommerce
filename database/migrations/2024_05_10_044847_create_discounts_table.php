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
        Schema::create('discounts', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('discount_id');
            $table->string('name');
            $table->string('description');
            $table->timestamp('date_start');
            $table->timestamp('date_end')->nullable();
            $table->string('image')->nullable();
            $table->integer('percentage')->default(0);
            $table->float('price', 11, 2)->nullable();
            $table->string('column_apply_for');
            $table->integer('is_combinable')->default(0);
            $table->tinyInteger('active')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
