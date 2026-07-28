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
        Schema::create('informations', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('information_id');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->noActionOnUpdate();
            $table->string('firstname');
            $table->string('lastname');
            $table->unsignedBigInteger('document_id');
            $table->foreign('document_id')->references('document_id')->on('documents')->noActionOnUpdate();
            $table->string('numberdocument');
            $table->string('photo')->nullable();
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->timestamp('birthdate')->nullable();
            $table->enum('gender',['F','M','I'])->default('I');
            $table->unsignedBigInteger('language_id');
            $table->foreign('language_id')->references('language_id')->on('languages')->noActionOnUpdate();
            $table->unsignedBigInteger('country_id');
            $table->foreign('country_id')->references('country_id')->on('countries')->noActionOnUpdate();
            $table->unsignedBigInteger('city_id');
            $table->foreign('city_id')->references('city_id')->on('cities')->noActionOnUpdate();
            $table->unsignedBigInteger('currency_id');
            $table->foreign('currency_id')->references('currency_id')->on('currencies')->noActionOnUpdate();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informations');
    }
};
