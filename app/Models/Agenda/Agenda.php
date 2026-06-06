<?php

namespace App\Models\Agenda;

use App\Models\Admin\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agenda extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'agenda';

    protected $fillable = [
        'inicio',
        'fim',
        'status',
        'origem',
        'usuario_id',
        'procedimento_consulta_id',
        'motivo_bloqueio',
    ];

    protected function casts(): array
    {
        return [
            'inicio' => 'datetime',
            'fim' => 'datetime',
        ];
    }

    public function procedimento(): BelongsTo
    {
        return $this->belongsTo(ProcedimentoConsulta::class, 'procedimento_consulta_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function reserva(): HasOne
    {
        return $this->hasOne(Reserva::class, 'agenda_id');
    }
}
