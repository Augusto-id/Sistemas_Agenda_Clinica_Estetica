<?php

namespace Database\Factories\Agenda;

use App\Models\Agenda\ProcedimentoConsulta;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProcedimentoConsultaFactory extends Factory
{
    protected $model = ProcedimentoConsulta::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(2, true),
            'tipo' => fake()->randomElement(['consulta', 'procedimento']),
            'duracao_minutos' => fake()->randomElement([30, 45, 50, 60, 90]),
            'ativo' => true,
        ];
    }
}
