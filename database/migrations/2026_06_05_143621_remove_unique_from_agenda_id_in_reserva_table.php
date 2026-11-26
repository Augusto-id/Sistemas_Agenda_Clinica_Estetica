<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Keep an index for the foreign key before removing the unique constraint.
        if (!Schema::hasIndex('reserva', 'reserva_agenda_id_index')) {
            Schema::table('reserva', function (Blueprint $table) {
                $table->index('agenda_id');
            });
        }

        if (Schema::hasIndex('reserva', 'reserva_agenda_id_unique')) {
            Schema::table('reserva', function (Blueprint $table) {
                $table->dropUnique(['agenda_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('reserva', function (Blueprint $table) {
            $table->unique('agenda_id');
        });

        if (Schema::hasIndex('reserva', 'reserva_agenda_id_index')) {
            Schema::table('reserva', function (Blueprint $table) {
                $table->dropIndex(['agenda_id']);
            });
        }
    }
};
