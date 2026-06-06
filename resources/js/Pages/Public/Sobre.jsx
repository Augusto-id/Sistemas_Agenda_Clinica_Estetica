import { Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { FaAward, FaUserShield, FaCheck } from 'react-icons/fa';
import PublicLayout from '../../Layouts/PublicLayout';

const fade = (delay = 0) => ({
    initial: { opacity: 0, y: 20 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.45, delay },
});

export default function Sobre() {
    return (
        <PublicLayout active="Sobre">
            {/* Page header */}
            <section className="pub-page-header">
                <div className="pub-container">
                    <h1>Sobre Nós</h1>
                    <p>Conheça a história e os valores do Débora Alves Centro Estética</p>
                </div>
            </section>

            {/* History */}
            <section className="pub-about-section">
                <div className="pub-container">
                    <div className="pub-about-main-grid">
                        <motion.div className="pub-about-main-image" {...fade(0)}>
                            <img src="/images/about-main.jpg" alt="Profissional em procedimento estético" />
                        </motion.div>
                        <motion.div className="pub-about-content" {...fade(0.12)}>
                            <h2>Nossa História</h2>
                            <p className="justificado">
                                Fundado em 2012 por Débora Alves, esteticista com formação internacional e mais de 13 anos de
                                experiência no mercado de beleza, o Centro Estética nasceu com o propósito de oferecer
                                tratamentos estéticos de excelência, aliando tecnologia de ponta e atendimento personalizado.
                            </p>
                            <p className="justificado">
                                Ao longo dos anos, nossa clínica se consolidou como referência em tratamentos faciais e corporais,
                                sempre acompanhando as tendências e inovações do mercado de estética, mas sem perder o cuidado
                                e a atenção individualizada que cada cliente merece.
                            </p>
                            <p className="justificado">
                                Hoje, contamos com uma equipe de profissionais altamente qualificados e equipamentos modernos
                                para proporcionar resultados efetivos e duradouros em cada procedimento realizado.
                            </p>
                            <div className="pub-founder-profile">
                                <div className="pub-founder-image">
                                    <img src="/images/founder.jpg" alt="Débora Alves" />
                                </div>
                                <div>
                                    <h3 style={{ marginBottom: '0.25rem' }}>Débora Alves</h3>
                                    <p className="pub-founder-title">Fundadora e Esteticista Chefe</p>
                                </div>
                            </div>
                        </motion.div>
                    </div>
                </div>
            </section>

            {/* Values */}
            <section className="pub-values-section">
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>Nossos Valores</h2>
                        <p>Princípios que norteiam nosso trabalho e compromisso com sua beleza e bem-estar</p>
                    </div>
                    <div className="pub-values-grid">
                        {[
                            { icon: <FaAward />, title: 'Excelência', desc: 'Buscamos a excelência em cada detalhe, desde o atendimento até os resultados dos procedimentos.' },
                            { icon: <FaUserShield />, title: 'Segurança', desc: 'Utilizamos protocolos seguros e equipamentos certificados para garantir sua saúde e bem-estar.' },
                            { icon: <FaCheck />, title: 'Ética', desc: 'Trabalhamos com transparência e respeito, sempre colocando o cliente em primeiro lugar.' },
                        ].map((v, i) => (
                            <motion.div className="pub-value-card" key={i} {...fade(i * 0.08)}>
                                <div className="pub-value-icon">{v.icon}</div>
                                <h3>{v.title}</h3>
                                <p>{v.desc}</p>
                            </motion.div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Space gallery */}
            <section className="pub-space-section">
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>Nosso Espaço</h2>
                        <p>Um ambiente confortável e acolhedor, pensado para proporcionar momentos de relaxamento e bem-estar</p>
                    </div>
                    <div className="pub-space-gallery">
                        {['/images/space-1.jpeg', '/images/space-2.jpeg', '/images/space-3.jpeg'].map((src, i) => (
                            <motion.div className="pub-space-item" key={i} {...fade(i * 0.08)}>
                                <img src={src} alt={`Espaço ${i + 1}`} />
                            </motion.div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Credentials */}
            <section className="pub-credentials-section">
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>Por Que Nos Escolher</h2>
                    </div>
                    <div className="pub-credentials-grid">
                        {[
                            { icon: '🏆', title: 'Profissionais Certificados',  desc: 'Equipe com formação especializada e constante atualização' },
                            { icon: '⚡', title: 'Tecnologia Avançada',          desc: 'Equipamentos modernos para resultados superiores' },
                            { icon: '💆', title: 'Atendimento Personalizado',    desc: 'Protocolos adaptados às necessidades individuais' },
                            { icon: '⭐', title: 'Satisfação Garantida',         desc: 'Acompanhamento durante e após os tratamentos' },
                        ].map((c, i) => (
                            <motion.div className="pub-credential-card" key={i} {...fade(i * 0.08)}>
                                <div className="pub-credential-icon">{c.icon}</div>
                                <h3>{c.title}</h3>
                                <p>{c.desc}</p>
                            </motion.div>
                        ))}
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
