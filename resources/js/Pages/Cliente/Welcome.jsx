import { Link, usePage } from '@inertiajs/react';
import { motion } from 'framer-motion';

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <div className="login-page">
            <motion.div
                className="login-card"
                style={{ maxWidth: 480 }}
                initial={{ opacity: 0, y: 24 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.4 }}
            >
                <div className="login-logo">
                    <div className="login-logo-icon">C</div>
                    <div className="login-clinic-name">Centro Estética<br />Debora Alves</div>
                </div>

                {auth?.user ? (
                    <>
                        <p style={{ textAlign: 'center', marginBottom: '1.5rem', color: 'var(--color-text-muted)' }}>
                            Olá, <strong style={{ color: 'var(--color-text-primary)' }}>{auth.user.nome_usuario}</strong>! O que deseja fazer?
                        </p>
                        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
                            <Link href="/agenda" className="btn btn-primary btn-full btn-lg">
                                Ver Agenda
                            </Link>
                            <Link href="/meus-agendamentos" className="btn btn-secondary btn-full btn-lg">
                                Meus Agendamentos
                            </Link>
                        </div>
                    </>
                ) : (
                    <>
                        <p style={{ textAlign: 'center', marginBottom: '1.5rem', color: 'var(--color-text-muted)' }}>
                            Agende seu horário de forma rápida e prática.
                        </p>
                        <Link href="/login" className="btn btn-primary btn-full btn-lg">
                            Entrar
                        </Link>
                    </>
                )}
            </motion.div>
        </div>
    );
}
