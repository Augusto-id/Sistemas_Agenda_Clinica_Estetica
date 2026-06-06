import { useState, useRef } from 'react';
import { router, usePage } from '@inertiajs/react';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import ptBrLocale from '@fullcalendar/core/locales/pt-br';
import { motion, AnimatePresence } from 'framer-motion';
import { HiOutlineXMark } from 'react-icons/hi2';
import AdminLayout from '../../Layouts/AdminLayout';

function Modal({ open, onClose, title, children, size }) {
    if (!open) return null;
    return (
        <AnimatePresence>
            <motion.div
                className="modal-overlay"
                initial={{ opacity: 0 }}
                animate={{ opacity: 1 }}
                exit={{ opacity: 0 }}
                onClick={onClose}
            >
                <motion.div
                    className={`modal${size === 'lg' ? ' modal-lg' : ''}`}
                    initial={{ opacity: 0, scale: 0.95, y: 20 }}
                    animate={{ opacity: 1, scale: 1, y: 0 }}
                    exit={{ opacity: 0, scale: 0.95 }}
                    transition={{ duration: 0.22 }}
                    onClick={e => e.stopPropagation()}
                >
                    <div className="modal-header">
                        <h2 className="modal-title">{title}</h2>
                        <button className="modal-close" onClick={onClose}><HiOutlineXMark /></button>
                    </div>
                    {children}
                </motion.div>
            </motion.div>
        </AnimatePresence>
    );
}

const STATUS_MAP = {
    disponivel: { label: 'Disponível', cls: 'badge-green' },
    bloqueado:  { label: 'Bloqueado',  cls: 'badge-yellow' },
    reservado:  { label: 'Reservado',  cls: 'badge-rose' },
};

const RESERVA_STATUS = {
    confirmada: { label: 'Confirmada', cls: 'badge-green' },
    cancelada:  { label: 'Cancelada',  cls: 'badge-red' },
    concluida:  { label: 'Concluída',  cls: 'badge-blue' },
    faltou:     { label: 'Faltou',     cls: 'badge-yellow' },
};

export default function AdminAgenda({ servicos, clientes, agenda, reservas }) {
    const calendarRef = useRef();

    // Modal: criar slot
    const [slotModal, setSlotModal] = useState(false);
    const [slotForm, setSlotForm] = useState({ data: '', hora_inicio: '', hora_fim: '', procedimento_consulta_id: '' });

    // Modal: gerenciar slot disponível
    const [gerenciarModal, setGerenciarModal] = useState(false);
    const [slotSelecionado, setSlotSelecionado] = useState(null);

    // Modal: reservar horário
    const [reservarModal, setReservarModal] = useState(false);
    const [reservarForm, setReservarForm] = useState({ cliente_id: '', procedimento_consulta_id: '', observacao: '' });

    // Modal: ver reserva
    const [verReservaModal, setVerReservaModal] = useState(false);
    const [reservaDetalhes, setReservaDetalhes] = useState(null);

    function handleDateClick(info) {
        setSlotForm(f => ({ ...f, data: info.dateStr, hora_inicio: '09:00', hora_fim: '10:00' }));
        setSlotModal(true);
    }

    function handleEventClick(info) {
        const { status } = info.event.extendedProps;
        if (status === 'disponivel') {
            setSlotSelecionado({
                id: info.event.id,
                inicio: info.event.start?.toLocaleString('pt-BR') ?? '',
                fim: info.event.end?.toLocaleString('pt-BR') ?? '',
            });
            setGerenciarModal(true);
        } else if (status === 'bloqueado') {
            if (confirm('Liberar este horário?')) {
                router.post(`/admin/agenda/${info.event.id}/liberar`);
            }
        } else if (status === 'reservado') {
            const p = info.event.extendedProps;
            setReservaDetalhes({
                id: p.reserva_id,
                servico: p.servico,
                status: p.reserva_status,
                origem: p.reserva_origem,
                observacao: p.reserva_observacao,
                clienteNome: p.cliente_nome,
                clienteEmail: p.cliente_email,
                inicio: info.event.start?.toLocaleString('pt-BR') ?? '',
                fim: info.event.end?.toLocaleString('pt-BR') ?? '',
            });
            setVerReservaModal(true);
        }
    }

    function submitSlot(e) {
        e.preventDefault();
        router.post('/admin/agenda/slots', slotForm, {
            onSuccess: () => setSlotModal(false),
        });
    }

    function submitReservar(e) {
        e.preventDefault();
        router.post('/admin/reservas', {
            agenda_id: slotSelecionado.id,
            ...reservarForm,
        }, {
            onSuccess: () => { setReservarModal(false); setGerenciarModal(false); },
        });
    }

    function cancelarSlot() {
        if (!slotSelecionado) return;
        if (!confirm('Cancelar definitivamente este horário?')) return;
        router.post(`/admin/agenda/${slotSelecionado.id}/cancelar`, {}, {
            onSuccess: () => setGerenciarModal(false),
        });
    }

    function bloquearSlot() {
        if (!slotSelecionado) return;
        router.post(`/admin/agenda/${slotSelecionado.id}/bloquear`, {}, {
            onSuccess: () => setGerenciarModal(false),
        });
    }

    return (
        <AdminLayout title="Agenda Administrativa" subtitle="Gerencie horários, reservas e disponibilidades">
            <motion.div initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.35 }}>
                {/* Calendar */}
                <div className="card" style={{ marginBottom: '1.5rem' }}>
                    <div className="card-header">
                        <span className="card-title">Calendário</span>
                        <span className="text-xs text-muted">Clique em um dia para criar slot · Clique em um evento para gerenciar</span>
                    </div>
                    <div className="card-body">
                        <FullCalendar
                            ref={calendarRef}
                            plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin]}
                            initialView="dayGridMonth"
                            locale={ptBrLocale}
                            headerToolbar={{ left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' }}
                            height="auto"
                            events="/admin/agenda/eventos"
                            dateClick={handleDateClick}
                            eventClick={handleEventClick}
                        />
                    </div>
                </div>

                {/* Slots Table */}
                <div className="card" style={{ marginBottom: '1.5rem' }}>
                    <div className="card-header">
                        <span className="card-title">Slots da agenda</span>
                    </div>
                    <div className="table-container" style={{ borderRadius: 0, border: 'none' }}>
                        <div className="table-scroll">
                            <table className="data-table">
                                <thead>
                                    <tr>
                                        <th>Início</th><th>Fim</th><th>Serviço</th><th>Status</th><th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {agenda.data.length === 0 ? (
                                        <tr><td colSpan={5} style={{ textAlign: 'center', color: 'var(--color-text-muted)', padding: '2rem' }}>Sem slots cadastrados.</td></tr>
                                    ) : agenda.data.map(slot => {
                                        const st = STATUS_MAP[slot.status] ?? { label: slot.status, cls: 'badge-rose' };
                                        return (
                                            <tr key={slot.id}>
                                                <td>{new Date(slot.inicio).toLocaleString('pt-BR')}</td>
                                                <td>{new Date(slot.fim).toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' })}</td>
                                                <td>{slot.procedimento?.nome ?? 'Qualquer serviço'}</td>
                                                <td><span className={`badge ${st.cls}`}>{st.label}</span></td>
                                                <td>
                                                    {slot.status === 'disponivel' && (
                                                        <button
                                                            className="btn btn-ghost btn-sm"
                                                            onClick={() => router.post(`/admin/agenda/${slot.id}/bloquear`)}
                                                        >Bloquear</button>
                                                    )}
                                                    {slot.status === 'bloqueado' && (
                                                        <button
                                                            className="btn btn-ghost btn-sm"
                                                            onClick={() => router.post(`/admin/agenda/${slot.id}/liberar`)}
                                                        >Liberar</button>
                                                    )}
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {agenda.links?.length > 3 && (
                        <div style={{ padding: '1rem 1.5rem', display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
                            {agenda.links.map((link, i) => (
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

                {/* Reservas Table */}
                <div className="card">
                    <div className="card-header">
                        <span className="card-title">Reservas</span>
                    </div>
                    <div className="table-container" style={{ borderRadius: 0, border: 'none' }}>
                        <div className="table-scroll">
                            <table className="data-table">
                                <thead>
                                    <tr>
                                        <th>Serviço</th><th>Cliente</th><th>Início</th><th>Status</th><th>Origem</th><th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {reservas.data.length === 0 ? (
                                        <tr><td colSpan={6} style={{ textAlign: 'center', color: 'var(--color-text-muted)', padding: '2rem' }}>Sem reservas.</td></tr>
                                    ) : reservas.data.map(r => {
                                        const st = RESERVA_STATUS[r.status] ?? { label: r.status, cls: 'badge-rose' };
                                        return (
                                            <tr key={r.id}>
                                                <td>{r.procedimento?.nome ?? '—'}</td>
                                                <td>{r.cliente?.nome_usuario ?? '—'}</td>
                                                <td>{r.agenda?.inicio ? new Date(r.agenda.inicio).toLocaleString('pt-BR') : '—'}</td>
                                                <td><span className={`badge ${st.cls}`}>{st.label}</span></td>
                                                <td><span className="badge badge-rose">{r.origem}</span></td>
                                                <td>
                                                    {r.status === 'confirmada' && (
                                                        <button
                                                            className="btn btn-danger btn-sm"
                                                            onClick={() => {
                                                                if (confirm('Cancelar esta reserva?')) {
                                                                    router.post(`/admin/reservas/${r.id}/cancelar`);
                                                                }
                                                            }}
                                                        >Cancelar</button>
                                                    )}
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {reservas.links?.length > 3 && (
                        <div style={{ padding: '1rem 1.5rem', display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
                            {reservas.links.map((link, i) => (
                                <button
                                    key={i}
                                    onClick={() => link.url && router.get(link.url, {}, { preserveState: true })}
                                    disabled={!link.url}
                                    className={`btn btn-sm ${link.active ? 'btn-primary' : 'btn-ghost'}`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ))}
                        </div>
                    )}
                </div>
            </motion.div>

            {/* Modal: Criar Slot */}
            <Modal open={slotModal} onClose={() => setSlotModal(false)} title="Criar slot de agenda">
                <form onSubmit={submitSlot}>
                    <div className="form-grid-2">
                        <div className="form-group">
                            <label className="form-label">Data</label>
                            <input type="date" className="form-input" required value={slotForm.data} onChange={e => setSlotForm(f => ({ ...f, data: e.target.value }))} />
                        </div>
                        <div className="form-group">
                            <label className="form-label">Hora início</label>
                            <input type="time" className="form-input" required value={slotForm.hora_inicio} onChange={e => setSlotForm(f => ({ ...f, hora_inicio: e.target.value }))} />
                        </div>
                        <div className="form-group">
                            <label className="form-label">Hora fim</label>
                            <input type="time" className="form-input" required value={slotForm.hora_fim} onChange={e => setSlotForm(f => ({ ...f, hora_fim: e.target.value }))} />
                        </div>
                        <div className="form-group">
                            <label className="form-label">Serviço específico (opcional)</label>
                            <select className="form-select" value={slotForm.procedimento_consulta_id} onChange={e => setSlotForm(f => ({ ...f, procedimento_consulta_id: e.target.value }))}>
                                <option value="">Qualquer serviço</option>
                                {servicos.map(s => <option key={s.id} value={s.id}>{s.nome} ({s.duracao_minutos} min)</option>)}
                            </select>
                        </div>
                    </div>
                    <div className="modal-footer">
                        <button type="button" onClick={() => setSlotModal(false)} className="btn btn-ghost">Fechar</button>
                        <button type="submit" className="btn btn-primary">Salvar slot</button>
                    </div>
                </form>
            </Modal>

            {/* Modal: Gerenciar Slot */}
            <Modal open={gerenciarModal} onClose={() => setGerenciarModal(false)} title="Gerenciar Horário">
                {slotSelecionado && (
                    <>
                        <div className="form-group" style={{ marginBottom: '1rem' }}>
                            <label className="form-label">Horário selecionado</label>
                            <input type="text" className="form-input" readOnly value={`${slotSelecionado.inicio} – ${slotSelecionado.fim}`} />
                        </div>
                        <div className="modal-footer">
                            <button type="button" onClick={() => setGerenciarModal(false)} className="btn btn-ghost">Fechar</button>
                            <button type="button" onClick={bloquearSlot} className="btn btn-secondary">Bloquear</button>
                            <button type="button" onClick={cancelarSlot} className="btn btn-danger">Cancelar Horário</button>
                            <button type="button" onClick={() => { setGerenciarModal(false); setReservarModal(true); }} className="btn btn-primary">Reservar</button>
                        </div>
                    </>
                )}
            </Modal>

            {/* Modal: Reservar Horário */}
            <Modal open={reservarModal} onClose={() => setReservarModal(false)} title="Reservar Horário" size="lg">
                <form onSubmit={submitReservar}>
                    <div className="form-grid-2">
                        <div className="form-group">
                            <label className="form-label">Início</label>
                            <input type="text" className="form-input" readOnly value={slotSelecionado?.inicio ?? ''} />
                        </div>
                        <div className="form-group">
                            <label className="form-label">Fim</label>
                            <input type="text" className="form-input" readOnly value={slotSelecionado?.fim ?? ''} />
                        </div>
                        <div className="form-group">
                            <label className="form-label">Cliente</label>
                            <select className="form-select" required value={reservarForm.cliente_id} onChange={e => setReservarForm(f => ({ ...f, cliente_id: e.target.value }))}>
                                <option value="">Selecione</option>
                                {clientes.map(c => <option key={c.id} value={c.id}>{c.nome_usuario}</option>)}
                            </select>
                        </div>
                        <div className="form-group">
                            <label className="form-label">Serviço</label>
                            <select className="form-select" required value={reservarForm.procedimento_consulta_id} onChange={e => setReservarForm(f => ({ ...f, procedimento_consulta_id: e.target.value }))}>
                                <option value="">Selecione</option>
                                {servicos.map(s => <option key={s.id} value={s.id}>{s.nome}</option>)}
                            </select>
                        </div>
                        <div className="form-group" style={{ gridColumn: '1 / -1' }}>
                            <label className="form-label">Observação</label>
                            <textarea className="form-textarea" rows={2} value={reservarForm.observacao} onChange={e => setReservarForm(f => ({ ...f, observacao: e.target.value }))} />
                        </div>
                    </div>
                    <div className="modal-footer">
                        <button type="button" onClick={() => setReservarModal(false)} className="btn btn-ghost">Fechar</button>
                        <button type="submit" className="btn btn-primary">Reservar</button>
                    </div>
                </form>
            </Modal>

            {/* Modal: Ver Reserva */}
            <Modal open={verReservaModal} onClose={() => setVerReservaModal(false)} title="Detalhes da Reserva" size="lg">
                {reservaDetalhes && (
                    <>
                        <div className="form-grid-2">
                            <div className="form-group"><label className="form-label">Reserva #</label><input className="form-input" readOnly value={reservaDetalhes.id ?? '—'} /></div>
                            <div className="form-group"><label className="form-label">Serviço</label><input className="form-input" readOnly value={reservaDetalhes.servico ?? '—'} /></div>
                            <div className="form-group"><label className="form-label">Início</label><input className="form-input" readOnly value={reservaDetalhes.inicio} /></div>
                            <div className="form-group"><label className="form-label">Fim</label><input className="form-input" readOnly value={reservaDetalhes.fim} /></div>
                            <div className="form-group"><label className="form-label">Status</label><input className="form-input" readOnly value={reservaDetalhes.status ?? '—'} /></div>
                            <div className="form-group"><label className="form-label">Origem</label><input className="form-input" readOnly value={reservaDetalhes.origem ?? '—'} /></div>
                            <div className="form-group"><label className="form-label">Cliente</label><input className="form-input" readOnly value={reservaDetalhes.clienteNome ?? '—'} /></div>
                            <div className="form-group"><label className="form-label">E-mail</label><input className="form-input" readOnly value={reservaDetalhes.clienteEmail ?? '—'} /></div>
                            <div className="form-group" style={{ gridColumn: '1 / -1' }}>
                                <label className="form-label">Observação</label>
                                <textarea className="form-textarea" rows={3} readOnly value={reservaDetalhes.observacao ?? ''} />
                            </div>
                        </div>
                        <div className="modal-footer">
                            <button type="button" onClick={() => setVerReservaModal(false)} className="btn btn-ghost">Fechar</button>
                        </div>
                    </>
                )}
            </Modal>
        </AdminLayout>
    );
}
