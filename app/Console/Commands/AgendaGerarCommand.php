<?php

namespace App\Console\Commands;

use App\Services\DisponibilidadeService;
use Illuminate\Console\Command;

class AgendaGerarCommand extends Command
{
    protected $signature = 'agenda:gerar {--dias=90 : Quantos dias à frente gerar}';
    protected $description = 'Gera slots de agenda automáticos para os próximos dias úteis (exclui seg, dom e feriados)';

    public function handle(DisponibilidadeService $service): void
    {
        $dias = (int) $this->option('dias');
        $this->info("Gerando slots para os próximos {$dias} dias úteis...");
        $service->garantirSlots($dias);
        $this->info('Slots gerados com sucesso.');
    }
}
