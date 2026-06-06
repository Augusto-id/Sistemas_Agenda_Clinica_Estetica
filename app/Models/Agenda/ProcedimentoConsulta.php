<?php

namespace App\Models\Agenda;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcedimentoConsulta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'procedimento_consulta';

    protected $fillable = [
        'nome',
        'tipo',
        'duracao_minutos',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }
}
