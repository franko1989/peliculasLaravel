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
        Schema::create('peliculas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->double('costo');
            $table->text('resumen');
            $table->date('estreno');
            $table->timestamps();

            //añadir la relacion de 1 a N con la tabla generos
            $table->unsignedBigInteger('genero_id');
            $table->foreign('genero_id')
                  ->references('id')
                  ->on('generos')
                  ->onDelete('cascade');

            //añadir la relacion de 1 a N con la tabla users
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peliculas');
    }
};
