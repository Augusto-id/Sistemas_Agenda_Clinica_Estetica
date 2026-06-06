<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agenda\Reserva;
use App\Models\Cliente\Cliente;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ClientesController extends AdminController
{
    public function index(): InertiaResponse
    {
        $clientes = Cliente::query()
            ->withCount('reservas')
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $agendados = Reserva::query()
            ->with(['agenda', 'cliente', 'procedimento'])
            ->where('reserva.status', 'confirmada')
            ->whereHas('agenda', fn ($q) => $q->where('inicio', '>=', now()))
            ->join('agenda', 'reserva.agenda_id', '=', 'agenda.id')
            ->orderBy('agenda.inicio')
            ->select('reserva.*')
            ->get();

        return Inertia::render('Admin/Clientes', [
            'clientes'  => $clientes,
            'agendados' => $agendados,
        ]);
    }
}
