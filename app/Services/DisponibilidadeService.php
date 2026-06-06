<?php

namespace App\Services;

use App\Models\Agenda\Agenda;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DisponibilidadeService
{
    // Feriados nacionais fixos (formato m-d)
    const FERIADOS_FIXOS = [
        '01-01', // Ano Novo
        '04-21', // Tiradentes
        '05-01', // Dia do Trabalhador
        '09-07', // Independência do Brasil
        '10-12', // Nossa Senhora Aparecida
        '11-02', // Finados
        '11-15', // Proclamação da República
        '11-20', // Consciência Negra
        '12-25', // Natal
    ];

    // Horário de funcionamento por dia da semana (0=Dom, 1=Seg, ..., 6=Sab)
    // Segunda (1) e Domingo (0) fechados — não estão listados
    const HORARIOS = [
        2 => ['inicio' => '09:00', 'fim' => '19:00'], // Terça
        3 => ['inicio' => '09:00', 'fim' => '19:00'], // Quarta
        4 => ['inicio' => '09:00', 'fim' => '19:00'], // Quinta
        5 => ['inicio' => '09:00', 'fim' => '19:00'], // Sexta
        6 => ['inicio' => '09:00', 'fim' => '15:00'], // Sábado
    ];

    const DURACAO_SLOT_MINUTOS = 60;

    /**
     * Garante que os próximos N dias úteis têm slots criados.
     * Idempotente: não cria duplicatas.
     */
    public function garantirSlots(int $dias = 90): void
    {
        $hoje = Carbon::today();
        $fim  = Carbon::today()->addDays($dias);

        foreach (CarbonPeriod::create($hoje, $fim) as $data) {
            if (!$this->ehDiaUtil($data)) {
                continue;
            }

            // Pula dias que já têm slots (de qualquer origem)
            if (Agenda::whereDate('inicio', $data)->exists()) {
                continue;
            }

            $this->criarSlotsParaDia($data);
        }
    }

    public function ehDiaUtil(Carbon $data): bool
    {
        $dow = $data->dayOfWeek; // 0=Dom, 1=Seg, ..., 6=Sab

        // Domingo e Segunda: fechado
        if (in_array($dow, [0, 1])) {
            return false;
        }

        // Feriados fixos
        if (in_array($data->format('m-d'), self::FERIADOS_FIXOS)) {
            return false;
        }

        // Feriados móveis (Carnaval, Sexta-feira Santa, Corpus Christi)
        if ($this->ehFeriadoMovel($data)) {
            return false;
        }

        return true;
    }

    private function criarSlotsParaDia(Carbon $data): void
    {
        $dow     = $data->dayOfWeek;
        $horario = self::HORARIOS[$dow] ?? null;

        if (!$horario) {
            return;
        }

        $cursor = Carbon::parse($data->format('Y-m-d') . ' ' . $horario['inicio']);
        $fimDia = Carbon::parse($data->format('Y-m-d') . ' ' . $horario['fim']);

        while ($cursor->copy()->addMinutes(self::DURACAO_SLOT_MINUTOS)->lte($fimDia)) {
            $fim = $cursor->copy()->addMinutes(self::DURACAO_SLOT_MINUTOS);

            Agenda::create([
                'inicio'  => $cursor->copy(),
                'fim'     => $fim,
                'status'  => 'disponivel',
                'origem'  => 'auto',
            ]);

            $cursor->addMinutes(self::DURACAO_SLOT_MINUTOS);
        }
    }

    private function ehFeriadoMovel(Carbon $data): bool
    {
        $feriados = $this->feriadosMoveis($data->year);
        return in_array($data->format('Y-m-d'), $feriados);
    }

    private function feriadosMoveis(int $ano): array
    {
        // Algoritmo de Meeus/Jones/Butcher para calcular Páscoa
        $a = $ano % 19;
        $b = intdiv($ano, 100);
        $c = $ano % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $mes = intdiv($h + $l - 7 * $m + 114, 31);
        $dia = (($h + $l - 7 * $m + 114) % 31) + 1;

        $pascoa = Carbon::createFromDate($ano, $mes, $dia);

        return [
            $pascoa->copy()->subDays(48)->format('Y-m-d'), // Segunda de Carnaval
            $pascoa->copy()->subDays(47)->format('Y-m-d'), // Terça de Carnaval
            $pascoa->copy()->subDays(2)->format('Y-m-d'),  // Sexta-feira Santa
            $pascoa->format('Y-m-d'),                       // Páscoa
            $pascoa->copy()->addDays(60)->format('Y-m-d'), // Corpus Christi
        ];
    }
}
