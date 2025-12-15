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
        Schema::create('asesores', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('apepat');
            $table->string('apemat');
            $table->string('edad')->nullable();
            $table->string('email')->unique();
            $table->timestamps();
           // $table->foreign('id_venta')->references('id_venta')->on('tipo_venta')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesores');
    }
};
