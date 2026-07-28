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
        Schema::create('warehouses', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('warehouse_id');
            $table->boolean('own');
            $table->string('name');
            $table->string('phone');
            $table->unsignedBigInteger('address_id');
            $table->foreign('address_id')->references('address_id')->on('addresses')->noActionOnUpdate();
            $table->unsignedBigInteger('provider_id')->nullable(); // If it's null, It's owner warehouse
            $table->foreign('provider_id')->references('provider_id')->on('providers')->noActionOnUpdate();
            $table->tinyInteger('active')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
