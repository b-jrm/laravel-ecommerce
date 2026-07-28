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
        Schema::create('providers', function (Blueprint $table) {
            
            $table->charset = 'utf8';
            $table->collation = 'utf8_spanish_ci';
            
            $table->bigIncrements('provider_id');
            $table->unsignedBigInteger('user_id')->nullable(); // Un proveedor, no necesariamente debe tener un usuario
            $table->foreign('user_id')->references('user_id')->on('users')->noActionOnUpdate();
            $table->string('name');
            $table->string('logo');
            $table->string('nit');
            $table->tinyInteger('active')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
