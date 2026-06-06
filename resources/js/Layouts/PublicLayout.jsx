import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { FaInstagram, FaFacebook, FaWhatsapp } from 'react-icons/fa';
import '../../css/public.css';

const NAV = [
    { href: '/',              label: 'Home' },
    { href: '/sobre',         label: 'Sobre' },
    { href: '/procedimentos', label: 'Procedimentos' },
    { href: '/contato',       label: 'Contato' },
];

export default function PublicLayout({ children, active }) {
    const { auth } = usePage().props;
    const [menuOpen, setMenuOpen] = useState(false);
    const agendarHref = auth?.user ? '/agenda' : '/login';

    return (
        <div className="public-layout">
            {/* WhatsApp float */}
            <a href="https://wa.me/553798437455" className="whatsapp-float" target="_blank" rel="noreferrer" title="WhatsApp">
                <FaWhatsapp />
            </a>

            {/* Header */}
            <header className="pub-header">
                <div className="pub-container">
                    <div className="pub-header-content">
                        <div className="pub-logo">
                            <Link href="/">
                                <h1>Débora Alves<span>Centro Estética</span></h1>
                            </Link>
                        </div>

                        <nav className="pub-nav-menu">
                            <ul className="pub-nav-list">
                                {NAV.map(n => (
                                    <li key={n.href}>
                                        <Link href={n.href} className={active === n.label ? 'active' : ''}>{n.label}</Link>
                                    </li>
                                ))}
                            </ul>
                            <Link href={agendarHref} className="pub-schedule-btn">Agendar</Link>
                        </nav>

                        <button className="pub-mobile-btn" onClick={() => setMenuOpen(true)} aria-label="Menu">
                            <span /><span /><span />
                        </button>
                    </div>
                </div>
            </header>

            {/* Mobile overlay + drawer */}
            <div className={`pub-mobile-overlay${menuOpen ? ' open' : ''}`} onClick={() => setMenuOpen(false)} />
            <div className={`pub-mobile-menu${menuOpen ? ' open' : ''}`}>
                <div className="pub-mobile-menu-header">
                    <h2>Menu</h2>
                    <button className="pub-close-btn" onClick={() => setMenuOpen(false)}>×</button>
                </div>
                <nav>
                    <ul>
                        {NAV.map(n => (
                            <li key={n.href}>
                                <Link href={n.href} className={active === n.label ? 'active' : ''} onClick={() => setMenuOpen(false)}>
                                    {n.label}
                                </Link>
                            </li>
                        ))}
                    </ul>
                    <Link href={agendarHref} className="pub-btn pub-btn-primary" style={{ display: 'block', textAlign: 'center', marginTop: '1rem' }} onClick={() => setMenuOpen(false)}>
                        Agendar
                    </Link>
                </nav>
            </div>

            {/* Page content */}
            <main>{children}</main>

            {/* Footer */}
            <footer className="pub-footer">
                <div className="pub-container">
                    <div className="pub-footer-grid">
                        <div className="pub-footer-about">
                            <h3>Débora Alves</h3>
                            <p>Centro de estética especializado em tratamentos faciais e corporais, com foco na saúde e beleza da pele.</p>
                            <div className="pub-social-icons">
                                <a href="https://www.instagram.com/esteticadebora.alves" target="_blank" rel="noreferrer" className="pub-social-icon"><FaInstagram /></a>
                                <a href="https://www.facebook.com/profile.php?id=100065215474255" target="_blank" rel="noreferrer" className="pub-social-icon"><FaFacebook /></a>
                            </div>
                        </div>

                        <div className="pub-footer-contact">
                            <h3>Contato</h3>
                            <ul>
                                <li><span className="icon">📍</span><span>Dr. Newton Pires, 251<br />Centro, Formiga - MG</span></li>
                                <li><span className="icon">📞</span><span>(37) 99843-7455</span></li>
                                <li><span className="icon">✉</span><span>clinicadeboraalves@gmail.com</span></li>
                            </ul>
                        </div>

                        <div className="pub-footer-hours">
                            <h3>Horário de Funcionamento</h3>
                            <ul>
                                <li>
                                    <span className="icon">⏱</span>
                                    <div><p>Segunda a Sexta</p><p>9h às 19h</p></div>
                                </li>
                                <li>
                                    <span className="icon">⏱</span>
                                    <div><p>Sábados</p><p>9h às 15h</p></div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div className="pub-footer-bottom">
                        <div className="pub-footer-links">
                            {NAV.map(n => <Link key={n.href} href={n.href}>{n.label}</Link>)}
                        </div>
                        <p className="pub-copyright">© {new Date().getFullYear()} Débora Alves Centro Estética. Todos os direitos reservados.</p>
                    </div>
                </div>
            </footer>
        </div>
    );
}
