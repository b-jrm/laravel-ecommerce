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
        Schema::create('documents_countries', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';

            $table->bigIncrements('document_country_id');
            $table->unsignedBigInteger('document_id');
            $table->foreign('document_id')->references('document_id')->on('documents')->noActionOnUpdate();
            $table->unsignedBigInteger('country_id');
            $table->foreign('country_id')->references('country_id')->on('countries')->noActionOnUpdate();
            $table->tinyInteger('active')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents_countries');
    }
};
