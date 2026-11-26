import { Link, usePage } from '@inertiajs/react';
import { motion } from 'framer-motion';
import PublicLayout from '../../Layouts/PublicLayout';

const fade = (delay = 0) => ({
    initial: { opacity: 0, y: 24 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.5, delay },
});

const SERVICES = [
    { img: '/images/service-1.jpeg', title: 'Limpeza de Pele Profunda', desc: 'Tratamento completo para remover impurezas, cravos e células mortas, deixando a pele limpa e renovada.' },
    { img: '/images/service-2.jpeg', title: 'Harmonização Corporal',    desc: 'Elimine até mais de 30cm em uma única sessão. Procedimento não invasivo, sem necessidade de repouso.' },
    { img: '/images/service-3.jpeg', title: 'Massagem Modeladora',      desc: 'Técnica que ajuda a reduzir medidas, combater a celulite e melhorar o contorno corporal.' },
];

const TESTIMONIALS = [
    { name: 'Patrícia Silva',    text: '"Eu fui pesar ontem eu assustei eu tava com 86 kilos aí agora eu estou com 79 eu tô de cara vou pesar hoje de novo não estou acreditando."' },
    { name: 'Amanda Costa',     text: '"Olha deixa eu te falar do dia 4 de junho até hoje dia 25 eu eliminei 9 quilos estou nas nuvens estou me amando MT obrigado gata pelo seu profissionalismo."' },
    { name: 'Juliana Aparecida', text: '"Eu tenho um prazer de falar que a clínica da Débora Alves e tudo de bom adorando meu resultado esse corpo e o meu. Estou amando. Se você tbm quer mudar seu corpo corre lá!"' },
];

export default function Home() {
    const { auth } = usePage().props;
    const agendarHref = auth?.user ? '/agenda' : '/login';

    return (
        <PublicLayout active="Home">
            {/* Hero */}
            <section className="pub-hero" style={{ backgroundImage: "url(/images/about-preview.jpg)" }}>
                <div className="pub-container">
                    <div className="pub-hero-content">
                        <motion.h2 {...fade(0)}>Eleve sua autoestima através da beleza</motion.h2>
                        <motion.p {...fade(0.1)}>
                            Tratamentos estéticos avançados personalizados para realçar sua beleza natural.
                            Experimente cuidados de qualidade com o Centro de Estética Débora Alves.
                        </motion.p>
                        <motion.div className="pub-hero-buttons" {...fade(0.2)}>
                            <Link href="/procedimentos" className="pub-btn pub-btn-primary">Nossos Tratamentos</Link>
                            <Link href={agendarHref} className="pub-btn pub-btn-outline">Agendar Consulta</Link>
                        </motion.div>
                    </div>
                </div>
            </section>

            {/* About preview */}
            <section className="pub-about-preview">
                <div className="pub-container">
                    <div className="pub-about-grid">
                        <motion.div className="pub-about-text" {...fade(0)}>
                            <h2>Sobre Débora Alves</h2>
                            <p className="justificado">
                                Com mais de 13 anos de experiência no mercado de estética, nosso centro oferece os tratamentos
                                mais avançados para cuidar da sua beleza e bem-estar. Somos especializados em procedimentos
                                faciais e corporais, utilizando tecnologia de ponta e produtos de alta qualidade.
                            </p>
                            <div className="pub-features">
                                <div className="pub-feature-item"><span>♥</span><span>Cuidado personalizado</span></div>
                                <div className="pub-feature-item"><span>✨</span><span>Profissionais certificados</span></div>
                                <div className="pub-feature-item"><span>★</span><span>Resultados comprovados</span></div>
                            </div>
                            <Link href="/sobre" className="pub-btn pub-btn-outline">Conheça nossa história</Link>
                        </motion.div>
                        <motion.div className="pub-about-image" {...fade(0.15)}>
                            <img src="/images/about-preview.jpg" alt="Profissional de estética" />
                        </motion.div>
                    </div>
                </div>
            </section>

            {/* Services */}
            <section className="pub-featured-services">
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>Nossos Procedimentos</h2>
                        <p>Conheça os tratamentos mais procurados em nosso centro de estética</p>
                    </div>
                    <div className="pub-services-grid">
                        {SERVICES.map((s, i) => (
                            <motion.div className="pub-service-card" key={i} {...fade(i * 0.08)}>
                                <div className="pub-service-image">
                                    <img src={s.img} alt={s.title} />
                                </div>
                                <div className="pub-service-content">
                                    <h3>{s.title}</h3>
                                    <p>{s.desc}</p>
                                    <Link href="/procedimentos" className="pub-btn-link">Saiba mais</Link>
                                </div>
                            </motion.div>
                        ))}
                    </div>
                    <div className="pub-section-footer">
                        <Link href="/procedimentos" className="pub-btn pub-btn-primary">Ver todos os procedimentos</Link>
                    </div>
                </div>
            </section>

            {/* Testimonials */}
            <section className="pub-testimonials">
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>O Que Nossos Clientes Dizem</h2>
                    </div>
                    <div className="pub-testimonials-grid">
                        {TESTIMONIALS.map((t, i) => (
                            <motion.div className="pub-testimonial-card" key={i} {...fade(i * 0.08)}>
                                <div className="pub-stars">★★★★★</div>
                                <p>{t.text}</p>
                                <div className="pub-client">{t.name}</div>
                            </motion.div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Instagram CTA */}
            <section className="pub-instagram">
                <div className="pub-container">
                    <div className="pub-section-header">
                        <h2>Siga-nos no Instagram</h2>
                        <p>Acompanhe nosso trabalho e as últimas novidades</p>
                    </div>
                    <a href="https://www.instagram.com/esteticadebora.alves" target="_blank" rel="noreferrer" className="pub-btn pub-btn-outline">
                        📷 @esteticadebora.alves
                    </a>
                </div>
            </section>

            {/* CTA */}
            <section className="pub-cta">
                <div className="pub-container">
                    <h2>Pronta para transformar sua beleza?</h2>
                    <p>Agende uma consulta e descubra o tratamento ideal para você. Nossa equipe está pronta para atendê-la.</p>
                    <Link href={agendarHref} className="pub-btn pub-btn-primary">Agendar Consulta</Link>
                </div>
            </section>
        </PublicLayout>
    );
}
