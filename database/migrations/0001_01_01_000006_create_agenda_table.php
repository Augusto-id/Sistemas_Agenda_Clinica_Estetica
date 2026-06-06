<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda', function (Blueprint $table) {
            $table->id();
            $table->dateTime('inicio');
            $table->dateTime('fim');
            $table->enum('status', ['disponivel', 'bloqueado', 'reservado'])->default('disponivel');
            $table->enum('origem', ['admin_manual', 'admin_liberacao'])->default('admin_manual');
            $table->foreignId('usuario_id')->constrained('usuario');
            $table->foreignId('procedimento_consulta_id')->nullable()->constrained('procedimento_consulta');
            $table->string('motivo_bloqueio', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('inicio');
            $table->index(['status', 'inicio']);
            $table->index(['usuario_id', 'inicio']);
            $table->index(['procedimento_consulta_id', 'inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda');
    }
};
