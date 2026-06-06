<?php

namespace Database\Seeders;

use App\Models\Agenda\ProcedimentoConsulta;
use Illuminate\Database\Seeder;

class ProcedimentoConsultaSeeder extends Seeder
{
    public function run(): void
    {
        $dados = [
            ['nome' => 'Consulta Psicológica', 'tipo' => 'consulta', 'duracao_minutos' => 50, 'ativo' => true],
            ['nome' => 'Limpeza de Pele', 'tipo' => 'procedimento', 'duracao_minutos' => 60, 'ativo' => true],
            ['nome' => 'Botox', 'tipo' => 'procedimento', 'duracao_minutos' => 45, 'ativo' => true],
            ['nome' => 'Massagem Modeladora', 'tipo' => 'procedimento', 'duracao_minutos' => 60, 'ativo' => true],
            ['nome' => 'Drenagem Linfática', 'tipo' => 'procedimento', 'duracao_minutos' => 60, 'ativo' => true],
        ];

        foreach ($dados as $item) {
            ProcedimentoConsulta::query()->updateOrCreate(
                ['nome' => $item['nome']],
                $item
            );
        }
    }
}
