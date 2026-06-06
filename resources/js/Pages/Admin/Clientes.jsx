import { usePage } from '@inertiajs/react';
import { motion } from 'framer-motion';
import AdminLayout from '../../Layouts/AdminLayout';

function formatDate(iso) {
    if (!iso) return '—';
    return new Date(iso).toLocaleDateString('pt-BR', {
        day: '2-digit', month: '2-digit', year: 'numeric',
    });
}

function formatDateTime(iso) {
    if (!iso) return '—';
    return new Date(iso).toLocaleString('pt-BR', {
        day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit',
    });
}

export default function Clientes({ clientes, agendados }) {
    const { flash } = usePage().props;

    return (
        <AdminLayout title="Clientes" subtitle="Lista de clientes cadastrados e agendamentos futuros">
            <motion.div initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.35 }}>

                {/* ── Clientes cadastrados ── */}
                <div className="card" style={{ marginBottom: '1.5rem' }}>
                    <div className="card-header">
                        <span className="card-title">Clientes Cadastrados</span>
                        <span className="badge badge-rose">{clientes.total} total</span>
                    </div>
                    <div className="table-scroll">
                        <table className="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nome Completo</th>
                                    <th>E-mail (login)</th>
                                    <th>Telefone</th>
                                    <th>Agendamentos</th>
                                    <th>Último login</th>
                                    <th>Cadastro</th>
                                </tr>
                            </thead>
                            <tbody>
                                {clientes.data.length === 0 && (
                                    <tr>
                                        <td colSpan={7} style={{ textAlign: 'center', color: 'var(--color-text-muted)', padding: '2rem' }}>
                                            Nenhum cliente cadastrado.
                                        </td>
                                    </tr>
                                )}
                                {clientes.data.map(c => (
                                    <tr key={c.id}>
                                        <td style={{ color: 'var(--color-text-muted)', fontSize: '0.78rem' }}>{c.id}</td>
                                        <td style={{ fontWeight: 500 }}>{c.nome_completo || <span style={{ color: 'var(--color-text-muted)' }}>—</span>}</td>
                                        <td>{c.nome_usuario}</td>
                                        <td>{c.telefone || <span style={{ color: 'var(--color-text-muted)' }}>—</span>}</td>
                                        <td>
                                            <span className={`badge ${c.reservas_count > 0 ? 'badge-green' : 'badge-blue'}`}>
                                                {c.reservas_count}
                                            </span>
                                        </td>
                                        <td style={{ fontSize: '0.82rem', color: 'var(--color-text-muted)' }}>{formatDateTime(c.ultimo_login)}</td>
                                        <td style={{ fontSize: '0.82rem', color: 'var(--color-text-muted)' }}>{formatDate(c.created_at)}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>

                    {/* Paginação */}
                    {clientes.last_page > 1 && (
                        <div style={{ display: 'flex', gap: '0.5rem', padding: '1rem 1.25rem', justifyContent: 'flex-end' }}>
                            {clientes.links.filter(l => l.url).map((link, i) => (
                                <a
                                    key={i}
                                    href={link.url}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                    className={`btn btn-sm ${link.active ? 'btn-primary' : 'btn-ghost'}`}
                                />
                            ))}
                        </div>
                    )}
                </div>

                {/* ── Agendamentos futuros ── */}
                <div className="card">
                    <div className="card-header">
                        <span className="card-title">Agendamentos Futuros Confirmados</span>
                        <span className="badge badge-green">{agendados.length} marcados</span>
                    </div>
                    <div className="table-scroll">
                        <table className="data-table">
                            <thead>
                                <tr>
                                    <th>Data / Horário</th>
                                    <th>Cliente</th>
                                    <th>E-mail</th>
                                    <th>Telefone</th>
                                    <th>Procedimento</th>
                                    <th>Origem</th>
                                    <th>Observação</th>
                                </tr>
                            </thead>
                            <tbody>
                                {agendados.length === 0 && (
                                    <tr>
                                        <td colSpan={7} style={{ textAlign: 'center', color: 'var(--color-text-muted)', padding: '2rem' }}>
                                            Nenhum agendamento futuro confirmado.
                                        </td>
                                    </tr>
                                )}
                                {agendados.map(r => (
                                    <tr key={r.id}>
                                        <td style={{ whiteSpace: 'nowrap' }}>
                                            <div style={{ fontWeight: 600 }}>{formatDateTime(r.agenda?.inicio)}</div>
                                            <div style={{ fontSize: '0.75rem', color: 'var(--color-text-muted)' }}>
                                                até {r.agenda?.fim ? new Date(r.agenda.fim).toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' }) : '—'}
                                            </div>
                                        </td>
                                        <td style={{ fontWeight: 500 }}>
                                            {r.cliente?.nome_completo || <span style={{ color: 'var(--color-text-muted)' }}>—</span>}
                                        </td>
                                        <td style={{ fontSize: '0.82rem' }}>{r.cliente?.nome_usuario || '—'}</td>
                                        <td style={{ fontSize: '0.82rem' }}>{r.cliente?.telefone || <span style={{ color: 'var(--color-text-muted)' }}>—</span>}</td>
                                        <td>
                                            <span className="badge badge-purple">{r.procedimento?.nome || '—'}</span>
                                        </td>
                                        <td>
                                            <span className={`badge ${r.origem === 'cliente' ? 'badge-blue' : 'badge-rose'}`}>
                                                {r.origem === 'cliente' ? 'App' : 'Admin'}
                                            </span>
                                        </td>
                                        <td style={{ fontSize: '0.82rem', color: 'var(--color-text-muted)', maxWidth: 180, overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>
                                            {r.observacao || '—'}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

            </motion.div>
        </AdminLayout>
    );
}
