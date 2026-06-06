<?php

namespace App\Models\Agenda;

use App\Models\Admin\Usuario;
use App\Models\Cliente\Cliente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reserva extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'reserva';

    protected $fillable = [
        'agenda_id',
        'cliente_id',
        'usuario_id',
        'procedimento_consulta_id',
        'origem',
        'status',
        'observacao',
        'cancelado_em',
    ];

    protected function casts(): array
    {
        return [
            'cancelado_em' => 'datetime',
        ];
    }

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function procedimento(): BelongsTo
    {
        return $this->belongsTo(ProcedimentoConsulta::class, 'procedimento_consulta_id');
    }
}
