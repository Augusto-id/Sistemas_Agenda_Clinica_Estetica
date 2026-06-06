<?php

namespace App\Models\Admin;

use App\Models\Agenda\Agenda;
use App\Models\Agenda\Reserva;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'usuario';

    protected $fillable = [
        'nome_usuario',
        'senha',
        'ultimo_login',
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'ultimo_login' => 'datetime',
            'senha' => 'hashed',
        ];
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class, 'usuario_id');
    }

    public function reservasCriadas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'usuario_id');
    }
}
