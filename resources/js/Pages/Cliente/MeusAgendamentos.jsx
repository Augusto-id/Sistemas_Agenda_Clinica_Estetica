import { router, usePage } from '@inertiajs/react';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import ptBrLocale from '@fullcalendar/core/locales/pt-br';
import { motion } from 'framer-motion';
import ClienteLayout from '../../Layouts/ClienteLayout';

const STATUS_LABELS = {
    confirmada: { label: 'Confirmada', cls: 'badge-green' },
    cancelada:  { label: 'Cancelada',  cls: 'badge-red' },
    concluida:  { label: 'Concluída',  cls: 'badge-blue' },
    faltou:     { label: 'Faltou',     cls: 'badge-yellow' },
};

export default function MeusAgendamentos({ reservas, filtros }) {
    function handleFilter(e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        router.get('/meus-agendamentos', Object.fromEntries(fd), { preserveState: true });
    }

    function handleClear() {
        router.get('/meus-agendamentos');
    }

    function fetchEvents(fetchInfo, successCallback, failureCallback) {
        const params = new URLSearchParams({
            data_inicial: filtros.data_inicial,
            data_final:   filtros.data_final,
            status:       filtros.status,
            start:        fetchInfo.startStr,
            end:          fetchInfo.endStr,
        });
        fetch(`/meus-agendamentos/eventos?${params}`)
            .then(r => r.json())
            .then(successCallback)
            .catch(failureCallback);
    }

    function handleEventClick(info) {
        const { status, pode_cancelar } = info.event.extendedProps;
        if (status !== 'confirmada') {
            alert('Somente agendamentos confirmados podem ser cancelados.');
            return;
        }
        if (!pode_cancelar) {
            alert('Cancelamento permitido apenas com no mínimo 30 minutos de antecedência.');
            return;
        }
        if (!confirm('Deseja cancelar este agendamento?')) return;
        router.post(`/meus-agendamentos/${info.event.id}/cancelar`);
    }

    return (
        <ClienteLayout title="Meus Agendamentos">
            <motion.div initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.35 }}>
                {/* Filters */}
                <div className="card" style={{ marginBottom: '1rem' }}>
                    <div className="card-body">
                        <form onSubmit={handleFilter} className="form-grid-2" style={{ alignItems: 'flex-end' }}>
                            <div className="form-group">
                                <label className="form-label">Data inicial</label>
                                <input type="date" name="data_inicial" className="form-input" defaultValue={filtros.data_inicial} />
                            </div>
                            <div className="form-group">
                                <label className="form-label">Data final</label>
                                <input type="date" name="data_final" className="form-input" defaultValue={filtros.data_final} />
                            </div>
                            <div className="form-group">
                                <label className="form-label">Status</label>
                                <select name="status" className="form-select" defaultValue={filtros.status}>
                                    <option value="">Todos</option>
                                    <option value="confirmada">Confirmada</option>
                                    <option value="cancelada">Cancelada</option>
                                    <option value="concluida">Concluída</option>
                                    <option value="faltou">Faltou</option>
                                </select>
                            </div>
                            <div style={{ display: 'flex', gap: '0.5rem' }}>
                                <button type="submit" className="btn btn-primary">Filtrar</button>
                                <button type="button" onClick={handleClear} className="btn btn-ghost">Limpar</button>
                            </div>
                        </form>
                    </div>
                </div>

                {/* Calendar */}
                <div className="card" style={{ marginBottom: '1rem' }}>
                    <div className="card-header">
                        <span className="card-title">Calendário</span>
                        <span className="text-xs text-muted">Clique em um evento para cancelar</span>
                    </div>
                    <div className="card-body">
                        <FullCalendar
                            plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin]}
                            initialView="dayGridMonth"
                            locale={ptBrLocale}
                            headerToolbar={{ left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' }}
                            height="auto"
                            events={fetchEvents}
                            eventClick={handleEventClick}
                        />
                    </div>
                </div>

                {/* Table */}
                <div className="card">
                    <div className="card-header">
                        <span className="card-title">Lista de agendamentos</span>
                    </div>
                    <div className="table-container" style={{ borderRadius: 0, border: 'none' }}>
                        <div className="table-scroll">
                            <table className="data-table">
                                <thead>
                                    <tr>
                                        <th>Serviço</th>
                                        <th>Data/Hora</th>
                                        <th>Status</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {reservas.data.length === 0 ? (
                                        <tr><td colSpan={4} style={{ textAlign: 'center', color: 'var(--color-text-muted)', padding: '2rem' }}>Nenhum agendamento encontrado.</td></tr>
                                    ) : reservas.data.map(r => {
                                        const st = STATUS_LABELS[r.status] ?? { label: r.status, cls: 'badge-rose' };
                                        return (
                                            <tr key={r.id}>
                                                <td>{r.procedimento?.nome ?? '—'}</td>
                                                <td>{r.agenda?.inicio ? new Date(r.agenda.inicio).toLocaleString('pt-BR') : '—'}</td>
                                                <td><span className={`badge ${st.cls}`}>{st.label}</span></td>
                                                <td>
                                                    {r.status === 'confirmada' && (
                                                        <button
                                                            className="btn btn-danger btn-sm"
                                                            onClick={() => {
                                                                if (confirm('Cancelar este agendamento?')) {
                                                                    router.post(`/meus-agendamentos/${r.id}/cancelar`);
                                                                }
                                                            }}
                                                        >
                                                            Cancelar
                                                        </button>
                                                    )}
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {/* Pagination */}
                    {reservas.links?.length > 3 && (
                        <div style={{ padding: '1rem 1.5rem', display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
                            {reservas.links.map((link, i) => (
                                <button
                                    key={i}
                                    onClick={() => link.url && router.get(link.url)}
                                    disabled={!link.url}
                                    className={`btn btn-sm ${link.active ? 'btn-primary' : 'btn-ghost'}`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ))}
                        </div>
                    )}
                </div>
            </motion.div>
        </ClienteLayout>
    );
}
