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
        Schema::create('addresses', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('address_id');
            $table->unsignedBigInteger('information_id');
            $table->foreign('information_id')->references('information_id')->on('informations')->noActionOnUpdate();
            $table->string('firstname');
            $table->string('lastname');
            $table->unsignedBigInteger('document_id')->nullable();
            $table->foreign('document_id')->references('document_id')->on('documents')->noActionOnUpdate();
            $table->string('numberdocument')->nullable();
            $table->string('name');
            $table->string('address');
            $table->string('parts')->nullable();
            $table->string('description')->nullable();
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->unsignedBigInteger('city_id');
            $table->foreign('city_id')->references('city_id')->on('cities')->noActionOnUpdate();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->foreign('location_id')->references('location_id')->on('locations')->noActionOnUpdate();
            $table->string('phone');
            $table->string('mobile')->nullable();
            $table->integer('is_billing')->nullable();
            $table->integer('is_shipping')->nullable();
            $table->tinyInteger('active')->default(1);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
