@extends('layouts.main_layout')

@section('content')
    <div class="page-container">
        <div class="card" style="max-width: 1080px;">
            <h1>Meus Agendamentos</h1>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if(session('loginError'))
                <div class="alert-warning">{{ session('loginError') }}</div>
            @endif

            <form method="GET" action="{{ route('cliente.meus-agendamentos') }}" class="grid grid-2">
                <div class="field">
                    <label>Data inicial</label>
                    <input type="date" name="data_inicial" value="{{ $filtros['data_inicial'] }}">
                </div>
                <div class="field">
                    <label>Data final</label>
                    <input type="date" name="data_final" value="{{ $filtros['data_final'] }}">
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">Todos</option>
                        <option value="confirmada" {{ $filtros['status'] === 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                        <option value="cancelada" {{ $filtros['status'] === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                        <option value="concluida" {{ $filtros['status'] === 'concluida' ? 'selected' : '' }}>Concluída</option>
                        <option value="faltou" {{ $filtros['status'] === 'faltou' ? 'selected' : '' }}>Faltou</option>
                    </select>
                </div>
                <div class="row" style="align-self:end;">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('cliente.meus-agendamentos') }}" class="btn btn-outline">Limpar</a>
                </div>
            </form>

            <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
            <div id="meus-agendamentos-calendar" style="margin-top: 1rem;"></div>
            <form id="cancelar-reserva-form" method="POST" style="display:none;">
                @csrf
            </form>
            <p class="hint-text" style="margin-top:.75rem;">
                Clique no evento para tentar cancelar. O sistema valida automaticamente a antecedência mínima de 30 minutos.
            </p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        (function () {
            const calendarEl = document.getElementById('meus-agendamentos-calendar');
            if (!calendarEl) return;

            const cancelarForm = document.getElementById('cancelar-reserva-form');
            const filtros = new URLSearchParams({
                data_inicial: '{{ $filtros['data_inicial'] }}',
                data_final: '{{ $filtros['data_final'] }}',
                status: '{{ $filtros['status'] }}'
            });

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'pt-br',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                height: 'auto',
                events: function(fetchInfo, successCallback, failureCallback) {
                    const params = new URLSearchParams(filtros.toString());
                    params.set('start', fetchInfo.startStr);
                    params.set('end', fetchInfo.endStr);
                    fetch('{{ route('cliente.meus-agendamentos.eventos') }}?' + params.toString())
                        .then(response => response.json())
                        .then(successCallback)
                        .catch(failureCallback);
                },
                eventClick: function(info) {
                    const status = info.event.extendedProps.status;
                    const podeCancelar = info.event.extendedProps.pode_cancelar;

                    if (status !== 'confirmada') {
                        alert('Somente agendamentos confirmados podem ser cancelados.');
                        return;
                    }

                    if (!podeCancelar) {
                        alert('Cancelamento permitido apenas com no mínimo 30 minutos de antecedência.');
                        return;
                    }

                    if (!confirm('Deseja cancelar este agendamento?')) return;
                    cancelarForm.action = '/meus-agendamentos/' + info.event.id + '/cancelar';
                    cancelarForm.submit();
                }
            });

            calendar.render();
        })();
    </script>
@endsection
