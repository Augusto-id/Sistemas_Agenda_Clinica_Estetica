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
        // Adiciona 'auto' ao ENUM de origem
        DB::statement("ALTER TABLE agenda MODIFY origem ENUM('admin_manual','admin_liberacao','auto') NOT NULL DEFAULT 'admin_manual'");

        // Torna usuario_id nullable para slots gerados automaticamente
        Schema::table('agenda', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE agenda MODIFY origem ENUM('admin_manual','admin_liberacao') NOT NULL DEFAULT 'admin_manual'");

        Schema::table('agenda', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable(false)->change();
        });
    }
};
