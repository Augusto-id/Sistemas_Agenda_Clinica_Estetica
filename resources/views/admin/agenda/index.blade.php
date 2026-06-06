@extends('admin.layouts.main_layout')

@section('content')
    <div class="page-container">
        <div class="card" style="max-width: 1200px;">
            <h1>Agenda Administrativa</h1>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if(session('loginError'))
                <div class="alert-warning">{{ session('loginError') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-warning">
                    @foreach($errors->all() as $erro)
                        <div>{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
            <div id="admin-calendar" style="margin: 1rem 0;"></div>
            <form id="bloquear-form" method="POST" style="display:none;">
                @csrf
            </form>
            <form id="cancelar-form" method="POST" style="display:none;">
                @csrf
            </form>
            <form id="liberar-form" method="POST" style="display:none;">
                @csrf
            </form>
            <div id="modal-slot-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;"></div>
            <div id="modal-slot" style="display:none;position:fixed;z-index:1000;left:50%;top:50%;transform:translate(-50%,-50%);width:min(92vw,520px);background:#fff;border-radius:14px;padding:1rem 1rem 1.25rem;">
                <h2 style="font-size:1.1rem;margin:0 0 .75rem;">Criar slot de agenda</h2>
                <form id="modal-slot-form" action="{{ route('admin.agenda.slots') }}" method="POST" class="grid grid-2">
                    @csrf
                    <div class="field">
                        <label>Data</label>
                        <input type="date" name="data" id="modal-data" required>
                    </div>
                    <div class="field">
                        <label>Hora início</label>
                        <input type="time" name="hora_inicio" id="modal-hora-inicio" required>
                    </div>
                    <div class="field">
                        <label>Hora fim</label>
                        <input type="time" name="hora_fim" id="modal-hora-fim" required>
                    </div>
                    <div class="field">
                        <label>Serviço específico (opcional)</label>
                        <select name="procedimento_consulta_id">
                            <option value="">Qualquer serviço</option>
                            @foreach($servicos as $servico)
                                <option value="{{ $servico->id }}">{{ $servico->nome }} ({{ $servico->duracao_minutos }} min)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row" style="align-self:end;">
                        <button type="submit" class="btn btn-primary">Salvar slot</button>
                        <button type="button" id="fechar-modal-slot" class="btn btn-outline">Fechar</button>
                    </div>
                </form>
            </div>
            <div id="modal-gerenciar" style="display:none;position:fixed;z-index:1000;left:50%;top:50%;transform:translate(-50%,-50%);width:min(92vw,520px);background:#fff;border-radius:14px;padding:1rem 1rem 1.25rem;">
                <h2 style="font-size:1.1rem;margin:0 0 .75rem;">Gerenciar Horário</h2>
                <div class="field">
                    <label>Horário selecionado</label>
                    <input type="text" id="gerenciar-horario" readonly>
                </div>
                <div class="row" style="margin-top:.75rem;">
                    <button type="button" id="abrir-modal-reservar-horario" class="btn btn-primary">Reservar Horário</button>
                    <button type="button" id="cancelar-horario-modal" class="btn btn-outline">Cancelar Horário</button>
                    <button type="button" id="bloquear-horario-modal" class="btn btn-outline">Bloquear Horário</button>
                    <button type="button" id="fechar-modal-gerenciar" class="btn btn-outline">Fechar</button>
                </div>
            </div>
            <div id="modal-reservar-horario" style="display:none;position:fixed;z-index:1000;left:50%;top:50%;transform:translate(-50%,-50%);width:min(92vw,620px);background:#fff;border-radius:14px;padding:1rem 1rem 1.25rem;">
                <h2 style="font-size:1.1rem;margin:0 0 .75rem;">Reservar Horário</h2>
                <form id="modal-reservar-form" action="{{ route('admin.reservas.criar') }}" method="POST" class="grid grid-2">
                    @csrf
                    <input type="hidden" name="agenda_id" id="modal-reservar-agenda-id">
                    <div class="field">
                        <label>Data/Hora início</label>
                        <input type="text" id="modal-reservar-inicio" readonly>
                    </div>
                    <div class="field">
                        <label>Data/Hora fim</label>
                        <input type="text" id="modal-reservar-fim" readonly>
                    </div>
                    <div class="field">
                        <label>Cliente</label>
                        <select name="cliente_id" required>
                            <option value="">Selecione</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}">{{ $cliente->nome_usuario }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Serviço</label>
                        <select name="procedimento_consulta_id" required>
                            <option value="">Selecione</option>
                            @foreach($servicos as $servico)
                                <option value="{{ $servico->id }}">{{ $servico->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Observação</label>
                        <textarea name="observacao" rows="2"></textarea>
                    </div>
                    <div class="row" style="align-self:end;">
                        <button type="submit" class="btn btn-primary">Reservar</button>
                        <button type="button" id="fechar-modal-reservar-horario" class="btn btn-outline">Fechar</button>
                    </div>
                </form>
            </div>
            <div id="modal-reserva" style="display:none;position:fixed;z-index:1000;left:50%;top:50%;transform:translate(-50%,-50%);width:min(92vw,560px);background:#fff;border-radius:14px;padding:1rem 1rem 1.25rem;">
                <h2 style="font-size:1.1rem;margin:0 0 .75rem;">Detalhes da reserva</h2>
                <div class="grid grid-2">
                    <div class="field"><label>Reserva</label><input id="reserva-id" type="text" readonly></div>
                    <div class="field"><label>Serviço</label><input id="reserva-servico" type="text" readonly></div>
                    <div class="field"><label>Data/Hora início</label><input id="reserva-inicio" type="text" readonly></div>
                    <div class="field"><label>Data/Hora fim</label><input id="reserva-fim" type="text" readonly></div>
                    <div class="field"><label>Status</label><input id="reserva-status" type="text" readonly></div>
                    <div class="field"><label>Origem</label><input id="reserva-origem" type="text" readonly></div>
                    <div class="field"><label>Nome do cliente</label><input id="reserva-cliente-nome" type="text" readonly></div>
                    <div class="field"><label>E-mail do cliente</label><input id="reserva-cliente-email" type="text" readonly></div>
                    <div class="field" style="grid-column:1/-1;">
                        <label>Observação</label>
                        <textarea id="reserva-observacao" rows="3" readonly></textarea>
                    </div>
                </div>
                <div class="row" style="margin-top:.5rem;">
                    <button type="button" id="fechar-modal-reserva" class="btn btn-outline">Fechar</button>
                </div>
            </div>

            <p class="hint-text">Clique em qualquer dia do calendário para abrir o modal de criação de slot.</p>

            <h2 class="section-title">Slots da agenda</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Início</th>
                            <th>Fim</th>
                            <th>Serviço</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agenda as $slot)
                            <tr>
                                <td>{{ $slot->inicio->format('d/m/Y H:i') }}</td>
                                <td>{{ $slot->fim->format('H:i') }}</td>
                                <td>{{ $slot->procedimento?->nome ?? 'Qualquer serviço' }}</td>
                                <td>
                                    <span class="badge {{ $slot->status === 'disponivel' ? 'badge-ok' : ($slot->status === 'bloqueado' ? 'badge-block' : 'badge-res') }}">
                                        {{ ucfirst($slot->status) }}
                                    </span>
                                </td>
                                <td class="row">
                                    @if($slot->status === 'disponivel')
                                        <form action="{{ route('admin.agenda.bloquear', $slot->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline">Bloquear</button>
                                        </form>
                                    @elseif($slot->status === 'bloqueado')
                                        <form action="{{ route('admin.agenda.liberar', $slot->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline">Liberar</button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Sem slots cadastrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 1rem;">
                {{ $agenda->links() }}
            </div>

            <h2 class="section-title">Reservas</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Serviço</th>
                            <th>Cliente</th>
                            <th>Início</th>
                            <th>Status</th>
                            <th>Origem</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservas as $reserva)
                            <tr>
                                <td>{{ $reserva->procedimento?->nome ?? '-' }}</td>
                                <td>{{ $reserva->cliente?->nome_usuario ?? '-' }}</td>
                                <td>{{ $reserva->agenda?->inicio?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>{{ ucfirst($reserva->status) }}</td>
                                <td>{{ ucfirst($reserva->origem) }}</td>
                                <td>
                                    @if($reserva->status === 'confirmada')
                                        <form action="{{ route('admin.reservas.cancelar', $reserva->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline">Cancelar</button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Sem reservas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 1rem;">
                {{ $reservas->links() }}
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        (function () {
            const calendarEl = document.getElementById('admin-calendar');
            if (!calendarEl) return;

            const bloquearForm = document.getElementById('bloquear-form');
            const cancelarForm = document.getElementById('cancelar-form');
            const liberarForm = document.getElementById('liberar-form');
            const modal = document.getElementById('modal-slot');
            const modalOverlay = document.getElementById('modal-slot-overlay');
            const modalData = document.getElementById('modal-data');
            const modalHoraInicio = document.getElementById('modal-hora-inicio');
            const modalHoraFim = document.getElementById('modal-hora-fim');
            const fecharModalBtn = document.getElementById('fechar-modal-slot');
            const modalGerenciar = document.getElementById('modal-gerenciar');
            const gerenciarHorario = document.getElementById('gerenciar-horario');
            const abrirModalReservarHorarioBtn = document.getElementById('abrir-modal-reservar-horario');
            const cancelarHorarioModalBtn = document.getElementById('cancelar-horario-modal');
            const bloquearHorarioModalBtn = document.getElementById('bloquear-horario-modal');
            const fecharModalGerenciarBtn = document.getElementById('fechar-modal-gerenciar');
            const modalReservarHorario = document.getElementById('modal-reservar-horario');
            const modalReservarAgendaId = document.getElementById('modal-reservar-agenda-id');
            const modalReservarInicio = document.getElementById('modal-reservar-inicio');
            const modalReservarFim = document.getElementById('modal-reservar-fim');
            const fecharModalReservarHorarioBtn = document.getElementById('fechar-modal-reservar-horario');
            const modalReserva = document.getElementById('modal-reserva');
            const fecharModalReservaBtn = document.getElementById('fechar-modal-reserva');
            let slotSelecionadoId = null;
            let slotSelecionadoInicio = '';
            let slotSelecionadoFim = '';

            const abrirModal = (dateStr) => {
                modalData.value = (dateStr || '').split('T')[0];
                modalHoraInicio.value = modalHoraInicio.value || '09:00';
                modalHoraFim.value = modalHoraFim.value || '10:00';
                modal.style.display = 'block';
                modalOverlay.style.display = 'block';
            };

            const fecharModal = () => {
                modal.style.display = 'none';
                if (modalGerenciar.style.display !== 'block' && modalReservarHorario.style.display !== 'block' && modalReserva.style.display !== 'block') {
                    modalOverlay.style.display = 'none';
                }
            };

            const abrirModalGerenciar = (event) => {
                slotSelecionadoId = event.id;
                slotSelecionadoInicio = event.start ? event.start.toLocaleString('pt-BR') : '';
                slotSelecionadoFim = event.end ? event.end.toLocaleString('pt-BR') : '';
                gerenciarHorario.value = slotSelecionadoInicio + ' - ' + (event.end ? event.end.toLocaleTimeString('pt-BR') : '');
                modalGerenciar.style.display = 'block';
                modalOverlay.style.display = 'block';
            };

            const fecharModalGerenciar = () => {
                modalGerenciar.style.display = 'none';
                if (modal.style.display !== 'block' && modalReservarHorario.style.display !== 'block' && modalReserva.style.display !== 'block') {
                    modalOverlay.style.display = 'none';
                }
            };

            const abrirModalReservarHorario = () => {
                modalReservarAgendaId.value = slotSelecionadoId || '';
                modalReservarInicio.value = slotSelecionadoInicio || '';
                modalReservarFim.value = slotSelecionadoFim || '';
                modalReservarHorario.style.display = 'block';
                modalOverlay.style.display = 'block';
            };

            const fecharModalReservarHorario = () => {
                modalReservarHorario.style.display = 'none';
                if (modal.style.display !== 'block' && modalGerenciar.style.display !== 'block' && modalReserva.style.display !== 'block') {
                    modalOverlay.style.display = 'none';
                }
            };

            const abrirModalReserva = (event) => {
                const props = event.extendedProps || {};
                document.getElementById('reserva-id').value = props.reserva_id || '-';
                document.getElementById('reserva-servico').value = props.servico || '-';
                document.getElementById('reserva-inicio').value = event.start ? event.start.toLocaleString('pt-BR') : '-';
                document.getElementById('reserva-fim').value = event.end ? event.end.toLocaleString('pt-BR') : '-';
                document.getElementById('reserva-status').value = props.reserva_status || '-';
                document.getElementById('reserva-origem').value = props.reserva_origem || '-';
                document.getElementById('reserva-cliente-nome').value = props.cliente_nome || '-';
                document.getElementById('reserva-cliente-email').value = props.cliente_email || '-';
                document.getElementById('reserva-observacao').value = props.reserva_observacao || '-';
                modalReserva.style.display = 'block';
                modalOverlay.style.display = 'block';
            };

            const fecharModalReserva = () => {
                modalReserva.style.display = 'none';
                if (modal.style.display !== 'block') {
                    modalOverlay.style.display = 'none';
                }
            };

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'pt-br',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                height: 'auto',
                events: '{{ route('admin.agenda.eventos') }}',
                dateClick: function(info) {
                    abrirModal(info.dateStr);
                },
                eventClick: function(info) {
                    const status = info.event.extendedProps.status;
                    if (status === 'disponivel') {
                        abrirModalGerenciar(info.event);
                    } else if (status === 'bloqueado') {
                        if (confirm('Liberar este horário?')) {
                            liberarForm.action = '/admin/agenda/' + info.event.id + '/liberar';
                            liberarForm.submit();
                        }
                    } else if (status === 'reservado') {
                        abrirModalReserva(info.event);
                    }
                }
            });

            modalOverlay.addEventListener('click', function () {
                fecharModal();
                fecharModalGerenciar();
                fecharModalReservarHorario();
                fecharModalReserva();
            });
            fecharModalBtn.addEventListener('click', fecharModal);
            fecharModalGerenciarBtn.addEventListener('click', fecharModalGerenciar);
            abrirModalReservarHorarioBtn.addEventListener('click', function () {
                fecharModalGerenciar();
                abrirModalReservarHorario();
            });
            cancelarHorarioModalBtn.addEventListener('click', function () {
                if (!slotSelecionadoId) return;
                if (!confirm('Deseja cancelar este horário definitivamente?')) return;
                cancelarForm.action = '/admin/agenda/' + slotSelecionadoId + '/cancelar';
                cancelarForm.submit();
            });
            bloquearHorarioModalBtn.addEventListener('click', function () {
                if (!slotSelecionadoId) return;
                bloquearForm.action = '/admin/agenda/' + slotSelecionadoId + '/bloquear';
                bloquearForm.submit();
            });
            fecharModalReservarHorarioBtn.addEventListener('click', fecharModalReservarHorario);
            fecharModalReservaBtn.addEventListener('click', fecharModalReserva);

            calendar.render();
        })();
    </script>
@endsection
