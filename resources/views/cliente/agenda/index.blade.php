@extends('layouts.main_layout')

@section('content')
    <div class="page-container">
        <div class="card" style="max-width: 980px;">
            <h1>Agenda da clínica</h1>
            <p>Selecione uma opção para verificar a disponibilidade de horários na agenda.</p>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if(session('loginError'))
                <div class="alert-warning">{{ session('loginError') }}</div>
            @endif

            <form method="GET" action="{{ route('cliente.agenda') }}" class="grid grid-2" style="margin-top: 1rem;">
                <div class="field">
                    <label>Tipo</label>
                    <select name="tipo" required onchange="this.form.submit()">
                        <option value="">Selecione</option>
                        <option value="consulta" {{ $tipo === 'consulta' ? 'selected' : '' }}>Consulta Psicológica</option>
                        <option value="procedimento" {{ $tipo === 'procedimento' ? 'selected' : '' }}>Procedimento Estético</option>
                    </select>
                </div>
                @if($tipo === 'procedimento')
                    <div class="field">
                        <label>Procedimento</label>
                        <select name="servico_id" required onchange="this.form.submit()">
                            <option value="">Selecione</option>
                            @foreach($servicosProcedimento as $servico)
                                <option value="{{ $servico->id }}" {{ (int) $servicoId === $servico->id ? 'selected' : '' }}>
                                    {{ $servico->nome }} ({{ $servico->duracao_minutos }} min)
                                </option>
                            @endforeach
                        </select>
                    </div>
                @elseif($tipo === 'consulta')
                    <div class="field">
                        <label>Consulta</label>
                        <select name="servico_id" required onchange="this.form.submit()">
                            <option value="">Selecione</option>
                            @foreach($servicosConsulta as $servico)
                                <option value="{{ $servico->id }}" {{ (int) $servicoId === $servico->id ? 'selected' : '' }}>
                                    {{ $servico->nome }} ({{ $servico->duracao_minutos }} min)
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </form>

            <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">

            <form id="reserva-form" action="{{ route('cliente.agenda.reservar') }}" method="POST" style="display:none;">
                @csrf
                <input type="hidden" name="agenda_id" id="agenda_id">
                <input type="hidden" name="procedimento_consulta_id" id="procedimento_consulta_id">
            </form>

            @if($servicoSelecionado)
                <div style="margin-top: 1rem;">
                    <strong>Serviço selecionado:</strong> {{ $servicoSelecionado->nome }}
                </div>
                <div id="cliente-calendar" style="margin-top: 1rem;"></div>
            @else
                <div class="alert-warning" style="margin-top: 1rem;">
                    Selecione o tipo e o serviço para carregar o calendário de horários disponíveis.
                </div>
            @endif
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        (function () {
            const calendarEl = document.getElementById('cliente-calendar');
            if (!calendarEl) return;

            const servicoId = '{{ $servicoSelecionado?->id }}';
            const eventosUrl = '{{ route('cliente.agenda.eventos') }}'
                + '?tipo={{ $tipo }}&servico_id=' + servicoId;

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'pt-br',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                height: 'auto',
                events: eventosUrl,
                eventClick: function(info) {
                    if (!confirm('Deseja reservar este horário?')) return;
                    document.getElementById('agenda_id').value = info.event.id;
                    document.getElementById('procedimento_consulta_id').value = servicoId;
                    document.getElementById('reserva-form').submit();
                }
            });

            calendar.render();
        })();
    </script>
@endsection
