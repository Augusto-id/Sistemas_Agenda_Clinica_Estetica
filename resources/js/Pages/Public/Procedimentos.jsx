import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';
import PublicLayout from '../../Layouts/PublicLayout';

const CATEGORIES = [
    { key: 'all',         label: 'Todos' },
    { key: 'procedimento', label: 'Procedimentos Estéticos' },
    { key: 'consulta',     label: 'Consultas' },
];

// Mapeamento de imagens por palavras-chave no nome do serviço
const IMAGE_MAP = [
    { keys: ['limpeza', 'pele'],        img: '/images/service-1.jpeg' },
    { keys: ['botox', 'toxina'],        img: '/images/service-B.jpeg' },
    { keys: ['massagem', 'modeladora'], img: '/images/service-3.jpeg' },
    { keys: ['harmoniz'],               img: '/images/service-2.jpeg' },
    { keys: ['drenagem', 'linfát'],     img: '/images/service-5.jpeg' },
    { keys: ['depilação', 'laser'],     img: '/images/service-6.jpeg' },
];

function getImage(nome) {
    const lower = nome.toLowerCase();
    for (const { keys, img } of IMAGE_MAP) {
        if (keys.some(k => lower.includes(k))) return img;
    }
    return '/images/about-preview.jpg';
}

const GALLERY = [
    { img: '/images/service-1.jpeg', label: 'Limpeza de Pele' },
    { img: '/images/service-B.jpeg', label: 'Botox' },
    { img: '/images/service-3.jpeg', label: 'Massagem Modeladora' },
    { img: '/images/service-5.jpeg', label: 'Drenagem Linfática' },
];

export default function Procedimentos({ servicos = [] }) {
    const { auth } = usePage().props;
    const [activeTab, setActiveTab] = useState('all');

    const visible = activeTab === 'all'
        ? servicos
        : servicos.filter(s => s.tipo === activeTab);

    function agendarHref(servico) {
        if (!auth?.user) return '/login';
        return `/agenda?tipo=${servico.tipo}&servico_id=${servico.id}`;
    }

    return (
        <PublicLayout active="Procedimentos">
            {/* Page header */}
            <section className="pub-page-header">
                <div className="pub-container">
                    <h1>Nossos Procedimentos</h1>
                    <p>Conheça os tratamentos estéticos que oferecemos para cuidar da sua beleza e bem-estar</p>
                </div>
            </section>

            {/* Gallery */}
            <section style={{ padding: 'var(--pub-spacing-xl) 0' }}>
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>Galeria de Tratamentos</h2>
                        <p>Veja alguns dos resultados obtidos com nossos procedimentos estéticos</p>
                    </div>
                    <div className="pub-service-gallery">
                        {GALLERY.map((g, i) => (
                            <motion.div
                                className="pub-gallery-item"
                                key={i}
                                initial={{ opacity: 0, scale: 0.97 }}
                                animate={{ opacity: 1, scale: 1 }}
                                transition={{ duration: 0.4, delay: i * 0.07 }}
                            >
                                <img src={g.img} alt={g.label} />
                                <div className="pub-gallery-overlay"><span>{g.label}</span></div>
                            </motion.div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Services with filter */}
            <section className="pub-procedures-section">
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>Tratamentos Disponíveis</h2>
                        <p>Clique em <strong>Agendar</strong> para reservar diretamente o horário do procedimento</p>
                    </div>

                    <div className="pub-category-tabs">
                        {CATEGORIES.map(c => (
                            <button
                                key={c.key}
                                className={`pub-category-tab${activeTab === c.key ? ' active' : ''}`}
                                onClick={() => setActiveTab(c.key)}
                            >
                                {c.label}
                            </button>
                        ))}
                    </div>

                    <div className="pub-procedures-grid">
                        <AnimatePresence mode="popLayout">
                            {visible.map((s, i) => (
                                <motion.div
                                    className="pub-service-card"
                                    key={s.id}
                                    initial={{ opacity: 0, y: 16 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    exit={{ opacity: 0, scale: 0.95 }}
                                    transition={{ duration: 0.3, delay: i * 0.05 }}
                                >
                                    <div className="pub-service-image">
                                        <img src={getImage(s.nome)} alt={s.nome} />
                                    </div>
                                    <div className="pub-service-content">
                                        <h3>{s.nome}</h3>
                                        <p style={{ color: 'var(--pub-text-light)', fontSize: '0.875rem', marginBottom: '0.5rem' }}>
                                            ⏱ Duração: {s.duracao_minutos} min
                                        </p>
                                        {/* Agendar button */}
                                        <Link
                                            href={agendarHref(s)}
                                            className="pub-btn pub-btn-primary"
                                            style={{ width: '100%', justifyContent: 'center', marginTop: '0.5rem' }}
                                        >
                                            Agendar
                                        </Link>
                                    </div>
                                </motion.div>
                            ))}
                        </AnimatePresence>

                        {visible.length === 0 && (
                            <p style={{ color: 'var(--pub-text-light)', gridColumn: '1/-1', textAlign: 'center', padding: '2rem' }}>
                                Nenhum procedimento encontrado nesta categoria.
                            </p>
                        )}
                    </div>
                </div>
            </section>

            {/* CTA */}
            <section className="pub-cta">
                <div className="pub-container">
                    <h2>Dúvidas sobre nossos procedimentos?</h2>
                    <p>Entre em contato conosco para uma consulta de avaliação. Nossa equipe está pronta para esclarecer todas as suas dúvidas.</p>
                    <Link href="/contato" className="pub-btn pub-btn-primary">Fale Conosco</Link>
                </div>
            </section>
        </PublicLayout>
    );
}
