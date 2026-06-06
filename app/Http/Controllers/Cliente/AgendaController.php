<?php

namespace App\Http\Controllers\Cliente;

use App\Models\Agenda\Agenda;
use App\Models\Agenda\ProcedimentoConsulta;
use App\Models\Agenda\Reserva;
use App\Services\DisponibilidadeService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class AgendaController extends ClienteController
{
    public function index(Request $request, DisponibilidadeService $disponibilidade): InertiaResponse
    {
        // Garante que os próximos 90 dias úteis têm slots disponíveis
        $disponibilidade->garantirSlots(90);

        $servicosConsulta = ProcedimentoConsulta::query()
            ->where('ativo', true)
            ->where('tipo', 'consulta')
            ->orderBy('nome')
            ->get();

        $servicosProcedimento = ProcedimentoConsulta::query()
            ->where('ativo', true)
            ->where('tipo', 'procedimento')
            ->orderBy('nome')
            ->get();

        $tipo = $request->string('tipo')->toString();
        $servicoId = $request->integer('servico_id');
        $servicoSelecionado = null;
        $slots = collect();

        if ($tipo === 'consulta' && !$servicoId) {
            $consultaPadrao = $servicosConsulta->firstWhere('nome', 'Consulta Psicológica') ?? $servicosConsulta->first();
            if ($consultaPadrao) {
                $servicoId = $consultaPadrao->id;
            }
        }

        if (in_array($tipo, ['consulta', 'procedimento'], true) && $servicoId) {
            $servicoSelecionado = ProcedimentoConsulta::query()
                ->where('ativo', true)
                ->where('id', $servicoId)
                ->first();

            if ($servicoSelecionado) {
                $slots = Agenda::query()
                    ->where('status', 'disponivel')
                    ->where('inicio', '>=', now())
                    ->where(function ($query) use ($servicoSelecionado) {
                        $query->whereNull('procedimento_consulta_id')
                            ->orWhere('procedimento_consulta_id', $servicoSelecionado->id);
                    })
                    ->orderBy('inicio')
                    ->get()
                    ->filter(fn (Agenda $agenda) => $agenda->inicio->diffInMinutes($agenda->fim) >= $servicoSelecionado->duracao_minutos)
                    ->values();
            }
        }

        return Inertia::render('Cliente/Agenda', [
            'tipo' => $tipo,
            'servicoId' => $servicoId,
            'servicoSelecionado' => $servicoSelecionado,
            'servicosConsulta' => $servicosConsulta,
            'servicosProcedimento' => $servicosProcedimento,
            'slots' => $slots,
        ]);
    }

    public function eventos(Request $request): JsonResponse
    {
        $tipo = $request->string('tipo')->toString();
        $servicoId = $request->integer('servico_id');
        $inicio = $request->string('start')->toString();
        $fim = $request->string('end')->toString();

        if (!in_array($tipo, ['consulta', 'procedimento'], true) || !$servicoId) {
            return response()->json([]);
        }

        $servicoSelecionado = ProcedimentoConsulta::query()
            ->where('ativo', true)
            ->where('id', $servicoId)
            ->first();

        if (!$servicoSelecionado) {
            return response()->json([]);
        }

        $query = Agenda::query()
            ->where('status', 'disponivel')
            ->where('inicio', '>=', now())
            ->where(function ($q) use ($servicoSelecionado) {
                $q->whereNull('procedimento_consulta_id')
                    ->orWhere('procedimento_consulta_id', $servicoSelecionado->id);
            });

        if ($inicio !== '') {
            $query->where('inicio', '>=', $inicio);
        }

        if ($fim !== '') {
            $query->where('inicio', '<=', $fim);
        }

        $eventos = $query->orderBy('inicio')->get()
            ->filter(fn (Agenda $agenda) => $agenda->inicio->diffInMinutes($agenda->fim) >= $servicoSelecionado->duracao_minutos)
            ->map(function (Agenda $slot) use ($servicoSelecionado) {
                return [
                    'id' => $slot->id,
                    'title' => $servicoSelecionado->nome,
                    'start' => $slot->inicio->toIso8601String(),
                    'end' => $slot->fim->toIso8601String(),
                    'backgroundColor' => '#2e7d32',
                    'borderColor' => '#2e7d32',
                ];
            })->values();

        return response()->json($eventos);
    }

    public function reservar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'agenda_id' => ['required', 'integer'],
            'procedimento_consulta_id' => ['required', 'integer'],
        ]);

        $clienteId = (int) session('user.id');

        $erro = DB::transaction(function () use ($dados, $clienteId) {
            $agenda = Agenda::query()->lockForUpdate()->find($dados['agenda_id']);
            $servico = ProcedimentoConsulta::query()->find($dados['procedimento_consulta_id']);

            if (!$agenda || !$servico || !$servico->ativo) {
                return 'Horário ou serviço inválido.';
            }

            if ($agenda->status !== 'disponivel') {
                return 'Este horário não está mais disponível.';
            }

            if ($agenda->inicio->lte(now())) {
                return 'Não é possível reservar um horário passado.';
            }

            if ($agenda->procedimento_consulta_id && $agenda->procedimento_consulta_id !== $servico->id) {
                return 'Este horário é exclusivo para outro serviço.';
            }

            if ($agenda->inicio->diffInMinutes($agenda->fim) < $servico->duracao_minutos) {
                return 'A duração do serviço não cabe no horário selecionado.';
            }

            Reserva::query()->create([
                'agenda_id' => $agenda->id,
                'cliente_id' => $clienteId,
                'procedimento_consulta_id' => $servico->id,
                'origem' => 'cliente',
                'status' => 'confirmada',
            ]);

            $agenda->status = 'reservado';
            $agenda->save();

            return null;
        });

        if ($erro) {
            return redirect()->back()->with('loginError', $erro);
        }

        return redirect()->route('cliente.meus-agendamentos')->with('success', 'Reserva realizada com sucesso.');
    }

    public function meusAgendamentos(Request $request): InertiaResponse
    {
        $clienteId = (int) session('user.id');
        $inicio = $request->string('data_inicial')->toString();
        $fim = $request->string('data_final')->toString();
        $status = $request->string('status')->toString();

        $query = Reserva::query()
            ->with(['agenda', 'procedimento'])
            ->where('cliente_id', $clienteId)
            ->orderByDesc('created_at');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($inicio !== '') {
            $query->whereHas('agenda', function ($q) use ($inicio) {
                $q->whereDate('inicio', '>=', $inicio);
            });
        }

        if ($fim !== '') {
            $query->whereHas('agenda', function ($q) use ($fim) {
                $q->whereDate('inicio', '<=', $fim);
            });
        }

        $reservas = $query->paginate(20)->withQueryString();

        return Inertia::render('Cliente/MeusAgendamentos', [
            'reservas' => $reservas,
            'filtros' => [
                'data_inicial' => $inicio,
                'data_final' => $fim,
                'status' => $status,
            ],
        ]);
    }

    public function meusAgendamentosEventos(Request $request): JsonResponse
    {
        $clienteId = (int) session('user.id');
        $inicio = $request->string('data_inicial')->toString();
        $fim = $request->string('data_final')->toString();
        $status = $request->string('status')->toString();
        $periodoInicio = $request->string('start')->toString();
        $periodoFim = $request->string('end')->toString();

        $query = Reserva::query()
            ->with(['agenda', 'procedimento'])
            ->where('cliente_id', $clienteId);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($inicio !== '') {
            $query->whereHas('agenda', function ($q) use ($inicio) {
                $q->whereDate('inicio', '>=', $inicio);
            });
        }

        if ($fim !== '') {
            $query->whereHas('agenda', function ($q) use ($fim) {
                $q->whereDate('inicio', '<=', $fim);
            });
        }

        if ($periodoInicio !== '') {
            $query->whereHas('agenda', function ($q) use ($periodoInicio) {
                $q->where('inicio', '>=', $periodoInicio);
            });
        }

        if ($periodoFim !== '') {
            $query->whereHas('agenda', function ($q) use ($periodoFim) {
                $q->where('inicio', '<=', $periodoFim);
            });
        }

        $eventos = $query->orderByDesc('created_at')->get()->map(function (Reserva $reserva) {
            if (!$reserva->agenda) {
                return null;
            }

            $podeCancelar = $reserva->status === 'confirmada' && now()->lt($reserva->agenda->inicio->copy()->subMinutes(30));

            $cor = $reserva->status === 'confirmada'
                ? '#2e7d32'
                : ($reserva->status === 'cancelada' ? '#ef6c00' : '#6a1b9a');

            return [
                'id' => $reserva->id,
                'title' => $reserva->procedimento->nome.' - '.ucfirst($reserva->status),
                'start' => $reserva->agenda->inicio->toIso8601String(),
                'end' => $reserva->agenda->fim->toIso8601String(),
                'backgroundColor' => $cor,
                'borderColor' => $cor,
                'extendedProps' => [
                    'status' => $reserva->status,
                    'pode_cancelar' => $podeCancelar,
                ],
            ];
        })->filter()->values();

        return response()->json($eventos);
    }

    public function cancelar(int $reservaId): RedirectResponse
    {
        $clienteId = (int) session('user.id');

        $erro = DB::transaction(function () use ($reservaId, $clienteId) {
            $reserva = Reserva::query()
                ->with('agenda')
                ->lockForUpdate()
                ->where('id', $reservaId)
                ->where('cliente_id', $clienteId)
                ->first();

            if (!$reserva || !$reserva->agenda) {
                return 'Reserva não encontrada.';
            }

            if ($reserva->status !== 'confirmada') {
                return 'Somente reservas confirmadas podem ser canceladas.';
            }

            $limite = Carbon::parse($reserva->agenda->inicio)->subMinutes(30);
            if (now()->greaterThanOrEqualTo($limite)) {
                return 'Cancelamento permitido apenas com no mínimo 30 minutos de antecedência.';
            }

            $reserva->status = 'cancelada';
            $reserva->cancelado_em = now();
            $reserva->save();

            $reserva->agenda->status = 'disponivel';
            $reserva->agenda->save();

            return null;
        });

        if ($erro) {
            return redirect()->back()->with('loginError', $erro);
        }

        return redirect()->back()->with('success', 'Agendamento cancelado com sucesso.');
    }
}
