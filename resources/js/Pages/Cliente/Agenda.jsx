import { useState, useCallback } from 'react';
import { router, usePage } from '@inertiajs/react';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import ptBrLocale from '@fullcalendar/core/locales/pt-br';
import { motion, AnimatePresence } from 'framer-motion';
import ClienteLayout from '../../Layouts/ClienteLayout';

function formatDate(iso) {
    return new Date(iso).toLocaleDateString('pt-BR', {
        weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
    });
}

function formatTime(iso) {
    return new Date(iso).toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
}

function groupByDate(slots) {
    const groups = {};
    for (const slot of slots) {
        const key = slot.inicio.substring(0, 10);
        if (!groups[key]) groups[key] = [];
        groups[key].push(slot);
    }
    return Object.entries(groups).sort(([a], [b]) => a.localeCompare(b));
}

export default function Agenda({ tipo, servicoId, servicoSelecionado, servicosConsulta, servicosProcedimento, slots = [] }) {
    const isMobile = typeof window !== 'undefined' && window.innerWidth < 768;
    const [viewMode, setViewMode] = useState(isMobile ? 'lista' : 'calendario');

    function handleTipoChange(e) {
        router.get('/agenda', { tipo: e.target.value }, { preserveState: false });
    }

    function handleServicoChange(e) {
        router.get('/agenda', { tipo, servico_id: e.target.value }, { preserveState: false });
    }

    const eventsUrl = useCallback(() => {
        if (!servicoSelecionado) return [];
        return `/agenda/eventos?tipo=${tipo}&servico_id=${servicoSelecionado.id}`;
    }, [tipo, servicoSelecionado]);

    function reservar(agendaId) {
        if (!confirm('Deseja reservar este horário?')) return;
        router.post('/agenda/reservar', {
            agenda_id: agendaId,
            procedimento_consulta_id: servicoSelecionado.id,
        });
    }

    function handleEventClick(info) {
        reservar(info.event.id);
    }

    const grupos = groupByDate(slots);

    return (
        <ClienteLayout title="Agenda da Clínica">
            <motion.div initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.35 }}>

                {/* Filtros */}
                <div className="card" style={{ marginBottom: '1rem' }}>
                    <div className="card-body">
                        <p style={{ fontSize: '0.875rem', color: 'var(--color-text-muted)', marginBottom: '1rem' }}>
                            Selecione o tipo de serviço e o procedimento para verificar os horários disponíveis.
                        </p>
                        <div className="form-grid-2">
                            <div className="form-group">
                                <label className="form-label">Tipo de serviço</label>
                                <select className="form-select" value={tipo} onChange={handleTipoChange}>
                                    <option value="">Selecione</option>
                                    <option value="consulta">Consulta Psicológica</option>
                                    <option value="procedimento">Procedimento Estético</option>
                                </select>
                            </div>

                            {tipo === 'procedimento' && (
                                <div className="form-group">
                                    <label className="form-label">Procedimento</label>
                                    <select className="form-select" value={servicoId || ''} onChange={handleServicoChange}>
                                        <option value="">Selecione</option>
                                        {servicosProcedimento.map(s => (
                                            <option key={s.id} value={s.id}>{s.nome} ({s.duracao_minutos} min)</option>
                                        ))}
                                    </select>
                                </div>
                            )}

                            {tipo === 'consulta' && (
                                <div className="form-group">
                                    <label className="form-label">Consulta</label>
                                    <select className="form-select" value={servicoId || ''} onChange={handleServicoChange}>
                                        <option value="">Selecione</option>
                                        {servicosConsulta.map(s => (
                                            <option key={s.id} value={s.id}>{s.nome} ({s.duracao_minutos} min)</option>
                                        ))}
                                    </select>
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* Conteúdo principal */}
                {!tipo && (
                    <div className="alert alert-info">Selecione o tipo de serviço para começar.</div>
                )}

                {tipo && !servicoSelecionado && (
                    <div className="alert alert-info">Selecione o serviço para visualizar os horários disponíveis.</div>
                )}

                {servicoSelecionado && (
                    <div className="card">
                        {/* Header com toggle de vista */}
                        <div className="card-header">
                            <div>
                                <span className="card-title">
                                    Horários — <span style={{ color: 'var(--color-rose-dark)' }}>{servicoSelecionado.nome}</span>
                                </span>
                                <span className="badge badge-green" style={{ marginLeft: '0.5rem' }}>{servicoSelecionado.duracao_minutos} min</span>
                            </div>
                            {/* Toggle calendário / lista */}
                            <div style={{ display: 'flex', gap: '0.375rem' }}>
                                <button
                                    onClick={() => setViewMode('lista')}
                                    className={`btn btn-sm ${viewMode === 'lista' ? 'btn-primary' : 'btn-ghost'}`}
                                    title="Vista em lista"
                                >
                                    ☰ Lista
                                </button>
                                <button
                                    onClick={() => setViewMode('calendario')}
                                    className={`btn btn-sm ${viewMode === 'calendario' ? 'btn-primary' : 'btn-ghost'}`}
                                    title="Vista calendário"
                                >
                                    📅 Calendário
                                </button>
                            </div>
                        </div>

                        <AnimatePresence mode="wait">
                            {/* ===== VISTA LISTA (mobile-friendly) ===== */}
                            {viewMode === 'lista' && (
                                <motion.div
                                    key="lista"
                                    initial={{ opacity: 0, y: 8 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    exit={{ opacity: 0 }}
                                    transition={{ duration: 0.2 }}
                                    style={{ padding: '1rem 1.25rem' }}
                                >
                                    {grupos.length === 0 ? (
                                        <p style={{ color: 'var(--color-text-muted)', textAlign: 'center', padding: '2rem' }}>
                                            Nenhum horário disponível para este serviço.
                                        </p>
                                    ) : (
                                        grupos.map(([data, slotsDodia]) => (
                                            <div key={data} style={{ marginBottom: '1.5rem' }}>
                                                {/* Cabeçalho do dia */}
                                                <div style={{
                                                    fontSize: '0.8rem',
                                                    fontWeight: 600,
                                                    textTransform: 'capitalize',
                                                    color: 'var(--color-rose-dark)',
                                                    borderBottom: '1px solid var(--color-rose-soft)',
                                                    paddingBottom: '0.4rem',
                                                    marginBottom: '0.75rem',
                                                    letterSpacing: '0.02em',
                                                }}>
                                                    {formatDate(slotsDodia[0].inicio)}
                                                </div>

                                                {/* Cards dos horários */}
                                                <div style={{
                                                    display: 'grid',
                                                    gridTemplateColumns: 'repeat(auto-fill, minmax(140px, 1fr))',
                                                    gap: '0.625rem',
                                                }}>
                                                    {slotsDodia.map(slot => (
                                                        <motion.button
                                                            key={slot.id}
                                                            whileTap={{ scale: 0.96 }}
                                                            onClick={() => reservar(slot.id)}
                                                            style={{
                                                                background: 'var(--color-rose-light)',
                                                                border: '1.5px solid var(--color-rose-soft)',
                                                                borderRadius: '12px',
                                                                padding: '0.875rem 0.75rem',
                                                                cursor: 'pointer',
                                                                display: 'flex',
                                                                flexDirection: 'column',
                                                                alignItems: 'center',
                                                                gap: '0.375rem',
                                                                transition: 'background 0.15s, border-color 0.15s',
                                                            }}
                                                            onMouseEnter={e => {
                                                                e.currentTarget.style.background = 'var(--color-rose-soft)';
                                                                e.currentTarget.style.borderColor = 'var(--color-rose-medium)';
                                                            }}
                                                            onMouseLeave={e => {
                                                                e.currentTarget.style.background = 'var(--color-rose-light)';
                                                                e.currentTarget.style.borderColor = 'var(--color-rose-soft)';
                                                            }}
                                                        >
                                                            <span style={{ fontSize: '1.35rem', fontWeight: 700, color: 'var(--color-rose-dark)', lineHeight: 1 }}>
                                                                {formatTime(slot.inicio)}
                                                            </span>
                                                            <span style={{ fontSize: '0.72rem', color: 'var(--color-text-muted)' }}>
                                                                até {formatTime(slot.fim)}
                                                            </span>
                                                            <span style={{
                                                                marginTop: '0.25rem',
                                                                fontSize: '0.7rem',
                                                                fontWeight: 600,
                                                                color: 'white',
                                                                background: 'var(--color-rose-dark)',
                                                                borderRadius: '6px',
                                                                padding: '0.2rem 0.6rem',
                                                            }}>
                                                                Agendar
                                                            </span>
                                                        </motion.button>
                                                    ))}
                                                </div>
                                            </div>
                                        ))
                                    )}
                                </motion.div>
                            )}

                            {/* ===== VISTA CALENDÁRIO ===== */}
                            {viewMode === 'calendario' && (
                                <motion.div
                                    key="calendario"
                                    initial={{ opacity: 0, y: 8 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    exit={{ opacity: 0 }}
                                    transition={{ duration: 0.2 }}
                                    className="card-body"
                                >
                                    <FullCalendar
                                        plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin]}
                                        initialView="dayGridMonth"
                                        locale={ptBrLocale}
                                        headerToolbar={{
                                            left: 'prev,next today',
                                            center: 'title',
                                            right: 'dayGridMonth,timeGridWeek,timeGridDay',
                                        }}
                                        height="auto"
                                        events={eventsUrl()}
                                        eventClick={handleEventClick}
                                    />
                                </motion.div>
                            )}
                        </AnimatePresence>
                    </div>
                )}
            </motion.div>
        </ClienteLayout>
    );
}
