<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reserva', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->unique()->constrained('agenda');
            $table->foreignId('cliente_id')->nullable()->constrained('cliente');
            $table->foreignId('usuario_id')->nullable()->constrained('usuario');
            $table->foreignId('procedimento_consulta_id')->constrained('procedimento_consulta');
            $table->enum('origem', ['cliente', 'admin']);
            $table->enum('status', ['confirmada', 'cancelada', 'concluida', 'faltou'])->default('confirmada');
            $table->text('observacao')->nullable();
            $table->dateTime('cancelado_em')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['cliente_id', 'status', 'created_at']);
            $table->index(['usuario_id', 'status', 'created_at']);
            $table->index(['procedimento_consulta_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reserva');
    }
};
