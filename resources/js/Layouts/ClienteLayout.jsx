import { useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';

export default function ClienteLayout({ children, title }) {
    const { auth, flash } = usePage().props;
    const url = usePage().url;
    const [menuOpen, setMenuOpen] = useState(false);

    function logout(e) {
        e.preventDefault();
        router.post('/logout');
        setMenuOpen(false);
    }

    const navLinks = [
        { href: '/', label: 'Início' },
        { href: '/agenda', label: 'Agenda' },
        { href: '/meus-agendamentos', label: 'Meus Agendamentos' },
    ];

    function isActive(href) {
        return url === href || url.startsWith(href + '?');
    }

    return (
        <div style={{ minHeight: '100vh', background: 'var(--color-bg)' }}>
            <nav className="client-nav">
                <Link href="/" className="client-nav-brand">
                    Centro Estética Debora Alves
                </Link>

                {/* Desktop links */}
                <div className="client-nav-links">
                    {navLinks.map(link => (
                        <Link
                            key={link.href}
                            href={link.href}
                            className={`client-nav-link${isActive(link.href) ? ' active' : ''}`}
                        >
                            {link.label}
                        </Link>
                    ))}
                </div>

                <div className="client-nav-right">
                    {auth?.user && (
                        <span className="client-nav-user">{auth.user.nome_usuario}</span>
                    )}
                    {auth?.user && (
                        <button onClick={logout} className="btn btn-secondary btn-sm">Sair</button>
                    )}
                    {/* Mobile hamburger */}
                    <button
                        className="client-mobile-hamburger"
                        onClick={() => setMenuOpen(m => !m)}
                        aria-label="Menu"
                    >
                        {menuOpen ? '✕' : '☰'}
                    </button>
                </div>
            </nav>

            {/* Mobile dropdown menu */}
            <AnimatePresence>
                {menuOpen && (
                    <motion.div
                        className="client-mobile-menu"
                        key="mobile-menu"
                        initial={{ opacity: 0, y: -8 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: -8 }}
                        transition={{ duration: 0.18 }}
                    >
                        {navLinks.map(link => (
                            <Link
                                key={link.href}
                                href={link.href}
                                className={`client-mobile-menu-link${isActive(link.href) ? ' active' : ''}`}
                                onClick={() => setMenuOpen(false)}
                            >
                                {link.label}
                            </Link>
                        ))}
                        {auth?.user && (
                            <button className="client-mobile-menu-link" onClick={logout}>
                                Sair da conta
                            </button>
                        )}
                    </motion.div>
                )}
            </AnimatePresence>

            <main className="client-main-content">
                {title && (
                    <div style={{ marginBottom: '1.25rem' }}>
                        <h1 className="page-title">{title}</h1>
                    </div>
                )}
                {flash?.success && (
                    <motion.div
                        className="alert alert-success"
                        initial={{ opacity: 0, y: -8 }}
                        animate={{ opacity: 1, y: 0 }}
                    >
                        {flash.success}
                    </motion.div>
                )}
                {flash?.loginError && (
                    <motion.div
                        className="alert alert-error"
                        initial={{ opacity: 0, y: -8 }}
                        animate={{ opacity: 1, y: 0 }}
                    >
                        {flash.loginError}
                    </motion.div>
                )}
                {children}
            </main>
        </div>
    );
}
