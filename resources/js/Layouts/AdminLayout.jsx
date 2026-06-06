import { useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    HiOutlineCalendar, HiOutlineHome,
    HiOutlineChevronLeft, HiOutlineChevronRight,
    HiOutlineArrowRightOnRectangle,
    HiOutlineBars3, HiOutlineXMark,
    HiOutlineUsers,
} from 'react-icons/hi2';

const navItems = [
    { href: '/admin/',         label: 'Início',   icon: HiOutlineHome },
    { href: '/admin/agenda',   label: 'Agenda',   icon: HiOutlineCalendar },
    { href: '/admin/clientes', label: 'Clientes', icon: HiOutlineUsers },
];

export default function AdminLayout({ children, title, subtitle }) {
    const { auth, flash } = usePage().props;
    const url = usePage().url;
    const [collapsed, setCollapsed] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);

    function logout(e) {
        e.preventDefault();
        router.post('/admin/logout');
    }

    function closeMobile() {
        setMobileOpen(false);
    }

    const adminName = auth?.admin?.nome_usuario ?? 'Admin';
    const initial = adminName.charAt(0).toUpperCase();

    return (
        <div className="app-shell">
            {/* Mobile sidebar overlay */}
            {mobileOpen && (
                <div className="sidebar-mobile-overlay" onClick={closeMobile} />
            )}

            {/* Sidebar */}
            <aside className={`sidebar${collapsed ? ' collapsed' : ''}${mobileOpen ? ' open' : ''}`}>
                <div className="sidebar-brand">
                    <div className="sidebar-logo">C</div>
                    {!collapsed && (
                        <div className="sidebar-brand-text">
                            <div className="sidebar-brand-name">Centro Estética</div>
                            <div className="sidebar-brand-sub">Debora Alves</div>
                        </div>
                    )}
                </div>

                <nav className="sidebar-nav">
                    <div className="sidebar-section-label">Menu</div>
                    {navItems.map(item => {
                        const Icon = item.icon;
                        const active = url === item.href || url.startsWith(item.href + '?') || (item.href !== '/admin/' && url.startsWith(item.href));
                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={`sidebar-link${active ? ' active' : ''}`}
                                onClick={closeMobile}
                            >
                                <span className="sidebar-link-icon"><Icon /></span>
                                <span className="sidebar-link-text">{item.label}</span>
                            </Link>
                        );
                    })}
                </nav>

                <div className="sidebar-footer">
                    <div className="sidebar-user">
                        <div className="sidebar-avatar">{initial}</div>
                        {!collapsed && (
                            <div className="sidebar-user-info">
                                <div className="sidebar-user-name">{adminName}</div>
                                <div className="sidebar-user-role">Administrador</div>
                            </div>
                        )}
                    </div>
                    <button
                        onClick={logout}
                        className="sidebar-link"
                        style={{ marginTop: '0.5rem', color: 'rgba(255,255,255,0.45)' }}
                    >
                        <span className="sidebar-link-icon"><HiOutlineArrowRightOnRectangle /></span>
                        <span className="sidebar-link-text">Sair</span>
                    </button>
                </div>
            </aside>

            {/* Main */}
            <div className={`main-content${collapsed ? ' sidebar-collapsed' : ''}`}>
                {/* Top Header */}
                <header className="top-header">
                    <div className="top-header-left">
                        {/* Desktop: collapse toggle */}
                        <button
                            className="desktop-collapse-btn"
                            onClick={() => setCollapsed(c => !c)}
                            style={{ background: 'none', border: 'none', cursor: 'pointer', color: 'var(--color-text-muted)', fontSize: '1.1rem', padding: '0.35rem' }}
                            aria-label="Colapsar menu"
                        >
                            {collapsed ? <HiOutlineChevronRight /> : <HiOutlineChevronLeft />}
                        </button>
                        {/* Mobile: hamburger */}
                        <button
                            className="mobile-hamburger"
                            onClick={() => setMobileOpen(m => !m)}
                            aria-label="Abrir menu"
                        >
                            {mobileOpen ? <HiOutlineXMark /> : <HiOutlineBars3 />}
                        </button>
                        <div className="top-header-greeting">
                            <strong>Painel Admin</strong> — Centro Estética Debora Alves
                        </div>
                    </div>
                    <div className="top-header-right">
                        <div className="header-avatar">{initial}</div>
                    </div>
                </header>

                <div className="page-content">
                    {title && (
                        <div style={{ marginBottom: '1.25rem' }}>
                            <h1 className="page-title">{title}</h1>
                            {subtitle && <p className="page-subtitle">{subtitle}</p>}
                        </div>
                    )}

                    <AnimatePresence mode="wait">
                        {flash?.success && (
                            <motion.div
                                className="alert alert-success"
                                initial={{ opacity: 0, y: -8 }}
                                animate={{ opacity: 1, y: 0 }}
                                exit={{ opacity: 0 }}
                            >
                                {flash.success}
                            </motion.div>
                        )}
                        {flash?.loginError && (
                            <motion.div
                                className="alert alert-error"
                                initial={{ opacity: 0, y: -8 }}
                                animate={{ opacity: 1, y: 0 }}
                                exit={{ opacity: 0 }}
                            >
                                {flash.loginError}
                            </motion.div>
                        )}
                    </AnimatePresence>

                    {children}
                </div>
            </div>
        </div>
    );
}
