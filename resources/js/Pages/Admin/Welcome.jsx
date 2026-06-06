import { Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { HiOutlineCalendar, HiOutlineArrowRight } from 'react-icons/hi2';
import AdminLayout from '../../Layouts/AdminLayout';

const fadeUp = (delay = 0) => ({
    initial: { opacity: 0, y: 20 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.4, delay },
});

export default function AdminWelcome() {
    return (
        <AdminLayout title="Dashboard" subtitle="Bem-vindo ao painel de gestão da clínica">
            <div className="stat-grid">
                {[
                    { icon: '📅', label: 'Acesse a Agenda', value: 'Agenda', cls: 'stat-icon-rose' },
                ].map((s, i) => (
                    <motion.div key={i} className="stat-card" {...fadeUp(i * 0.07)}>
                        <div className={`stat-icon ${s.cls}`}>{s.icon}</div>
                        <div className="stat-info">
                            <div className="stat-label">{s.label}</div>
                        </div>
                    </motion.div>
                ))}
            </div>

            <motion.div className="card" {...fadeUp(0.1)}>
                <div className="card-body" style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', padding: '3rem 2rem', textAlign: 'center', gap: '1.25rem' }}>
                    <div style={{ width: 72, height: 72, borderRadius: 20, background: 'var(--color-rose-light)', display: 'flex', alignItems: 'center', justifyContent: 'center', fontSize: '2rem' }}>
                        <HiOutlineCalendar style={{ color: 'var(--color-rose-dark)' }} />
                    </div>
                    <div>
                        <h2 style={{ fontFamily: 'var(--font-serif)', fontSize: '1.4rem', marginBottom: '0.5rem' }}>Gerencie sua agenda</h2>
                        <p style={{ color: 'var(--color-text-muted)', maxWidth: 400 }}>
                            Crie slots de horários, visualize reservas, gerencie clientes e procedimentos tudo em um só lugar.
                        </p>
                    </div>
                    <Link href="/admin/agenda" className="btn btn-primary btn-lg" style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem' }}>
                        Abrir Agenda <HiOutlineArrowRight />
                    </Link>
                </div>
            </motion.div>
        </AdminLayout>
    );
}
