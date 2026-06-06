<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procedimento_consulta', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120)->unique();
            $table->enum('tipo', ['consulta', 'procedimento']);
            $table->unsignedSmallInteger('duracao_minutos');
            $table->boolean('ativo')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['tipo', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procedimento_consulta');
    }
};
