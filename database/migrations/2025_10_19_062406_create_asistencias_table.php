<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained()->onDelete('cascade');
            $table->date('fecha');
            $table->enum('asistio', ['si', 'no'])->default('si');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Evitar duplicados por fecha y matrícula
            $table->unique(['matricula_id', 'fecha']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('asistencias');
    }
};
