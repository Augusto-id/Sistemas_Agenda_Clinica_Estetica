<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agenda\Agenda;
use App\Models\Agenda\ProcedimentoConsulta;
use App\Models\Agenda\Reserva;
use App\Models\Cliente\Cliente;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class AgendaController extends AdminController
{
    public function index(Request $request): InertiaResponse
    {
        $servicos = ProcedimentoConsulta::query()->where('ativo', true)->orderBy('nome')->get();
        $clientes = Cliente::query()->orderBy('nome_usuario')->get();

        $agenda = Agenda::query()
            ->with(['reserva.cliente', 'procedimento'])
            ->orderBy('inicio')
            ->paginate(30)
            ->withQueryString();

        $reservas = Reserva::query()
            ->with(['agenda', 'cliente', 'procedimento'])
            ->whereHas('agenda')
            ->orderByDesc('created_at')
            ->paginate(20, ['*'], 'reservas_page')
            ->withQueryString();

        return Inertia::render('Admin/Agenda', [
            'servicos' => $servicos,
            'clientes' => $clientes,
            'agenda' => $agenda,
            'reservas' => $reservas,
        ]);
    }

    public function eventos(Request $request): JsonResponse
    {
        $inicio = $request->string('start')->toString();
        $fim = $request->string('end')->toString();

        $query = Agenda::query()->with(['procedimento', 'reserva.cliente', 'reserva.procedimento']);

        if ($inicio !== '') {
            $query->where('inicio', '>=', $inicio);
        }

        if ($fim !== '') {
            $query->where('inicio', '<=', $fim);
        }

        $eventos = $query->orderBy('inicio')->get()->map(function (Agenda $slot) {
            $titulo = ($slot->procedimento?->nome ?? 'Disponibilidade').' - '.ucfirst($slot->status);
            if ($slot->reserva && $slot->reserva->cliente) {
                $titulo .= ' ('.$slot->reserva->cliente->nome_usuario.')';
            }

            $cor = $slot->status === 'disponivel'
                ? '#2e7d32'
                : ($slot->status === 'bloqueado' ? '#ef6c00' : '#ad1457');

            $clienteNomeUsuario = $slot->reserva?->cliente?->nome_usuario;
            $clienteNome = $clienteNomeUsuario
                ? (str_contains($clienteNomeUsuario, '@') ? explode('@', $clienteNomeUsuario)[0] : $clienteNomeUsuario)
                : null;
            $clienteEmail = $clienteNomeUsuario && str_contains($clienteNomeUsuario, '@')
                ? $clienteNomeUsuario
                : null;

            return [
                'id' => $slot->id,
                'title' => $titulo,
                'start' => $slot->inicio->toIso8601String(),
                'end' => $slot->fim->toIso8601String(),
                'backgroundColor' => $cor,
                'borderColor' => $cor,
                'extendedProps' => [
                    'status' => $slot->status,
                    'reserva_id' => $slot->reserva?->id,
                    'reserva_status' => $slot->reserva?->status,
                    'reserva_origem' => $slot->reserva?->origem,
                    'reserva_observacao' => $slot->reserva?->observacao,
                    'servico' => $slot->reserva?->procedimento?->nome ?? $slot->procedimento?->nome,
                    'cliente_nome' => $clienteNome,
                    'cliente_email' => $clienteEmail,
                ],
            ];
        });

        return response()->json($eventos);
    }

    public function criarSlots(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'data' => ['required', 'date'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fim' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'procedimento_consulta_id' => ['nullable', 'integer', 'exists:procedimento_consulta,id'],
        ]);

        $inicio = Carbon::parse($dados['data'].' '.$dados['hora_inicio']);
        $fim = Carbon::parse($dados['data'].' '.$dados['hora_fim']);
        $usuarioId = (int) session('admin.id');

        DB::transaction(function () use ($inicio, $fim, $dados, $usuarioId) {
            Agenda::query()->create([
                'inicio' => $inicio,
                'fim' => $fim,
                'status' => 'disponivel',
                'origem' => 'admin_manual',
                'usuario_id' => $usuarioId,
                'procedimento_consulta_id' => $dados['procedimento_consulta_id'] ?? null,
            ]);
        });

        return redirect()->back()->with('success', 'Slots criados com sucesso.');
    }

    public function bloquear(int $agendaId): RedirectResponse
    {
        $agenda = Agenda::query()->find($agendaId);
        if ($agenda && $agenda->status === 'disponivel') {
            $agenda->status = 'bloqueado';
            $agenda->save();
        }

        return redirect()->back();
    }

    public function liberar(int $agendaId): RedirectResponse
    {
        $agenda = Agenda::query()->find($agendaId);
        if ($agenda && $agenda->status === 'bloqueado') {
            $agenda->status = 'disponivel';
            $agenda->save();
        }

        return redirect()->back();
    }

    public function cancelarHorario(int $agendaId): RedirectResponse
    {
        $agenda = Agenda::query()->find($agendaId);
        if (!$agenda) {
            return redirect()->back()->with('loginError', 'Horário não encontrado.');
        }

        if ($agenda->status === 'reservado') {
            return redirect()->back()->with('loginError', 'Não é possível cancelar definitivamente um horário reservado.');
        }

        $agenda->delete();

        return redirect()->back()->with('success', 'Horário cancelado definitivamente.');
    }

    public function reservar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'agenda_id' => ['required', 'integer'],
            'cliente_id' => ['required', 'integer', 'exists:cliente,id'],
            'procedimento_consulta_id' => ['required', 'integer', 'exists:procedimento_consulta,id'],
            'observacao' => ['nullable', 'string', 'max:1000'],
        ]);

        $usuarioId = (int) session('admin.id');

        $erro = DB::transaction(function () use ($dados, $usuarioId) {
            $agenda = Agenda::query()->lockForUpdate()->find($dados['agenda_id']);
            $servico = ProcedimentoConsulta::query()->find($dados['procedimento_consulta_id']);

            if (!$agenda || !$servico || !$servico->ativo) {
                return 'Horário ou serviço inválido.';
            }

            if ($agenda->status !== 'disponivel') {
                return 'Este horário não está disponível.';
            }

            if ($agenda->procedimento_consulta_id && $agenda->procedimento_consulta_id !== $servico->id) {
                return 'Este horário é exclusivo para outro serviço.';
            }

            if ($agenda->inicio->diffInMinutes($agenda->fim) < $servico->duracao_minutos) {
                return 'A duração do serviço não cabe no horário selecionado.';
            }

            Reserva::query()->create([
                'agenda_id' => $agenda->id,
                'cliente_id' => $dados['cliente_id'],
                'usuario_id' => $usuarioId,
                'procedimento_consulta_id' => $servico->id,
                'origem' => 'admin',
                'status' => 'confirmada',
                'observacao' => $dados['observacao'] ?? null,
            ]);

            $agenda->status = 'reservado';
            $agenda->save();

            return null;
        });

        if ($erro) {
            return redirect()->back()->with('loginError', $erro);
        }

        return redirect()->back()->with('success', 'Reserva criada com sucesso.');
    }

    public function cancelarReserva(int $reservaId): RedirectResponse
    {
        $reserva = Reserva::query()->with('agenda')->find($reservaId);
        if (!$reserva || !$reserva->agenda || $reserva->status !== 'confirmada') {
            return redirect()->back();
        }

        DB::transaction(function () use ($reserva) {
            $reserva->status = 'cancelada';
            $reserva->cancelado_em = now();
            $reserva->save();

            $reserva->agenda->status = 'disponivel';
            $reserva->agenda->save();
        });

        return redirect()->back()->with('success', 'Reserva cancelada.');
    }
}
