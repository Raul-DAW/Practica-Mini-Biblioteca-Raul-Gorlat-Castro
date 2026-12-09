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
        Schema::create('autors', function (Blueprint $table) {
            $table->id();

            //Nombre
            $table->string('nombre', 100);

            //Apellidos
            $table->string('apellidos', 150);

            //Nacionalidad
            $table->string('nacionalidad', 60)->nullable();

            //Fecha de nacimiento
            $table->date('fecha_nacimiento')->nullable();

            $table->timestamps();

            //Nombre y apellidos no se pueden repetir juntos
            $table->unique(['nombre', 'apellidos']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autors');
    }
};