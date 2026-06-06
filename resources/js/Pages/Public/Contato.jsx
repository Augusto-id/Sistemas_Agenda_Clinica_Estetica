import { motion } from 'framer-motion';
import { FaInstagram, FaFacebook } from 'react-icons/fa';
import PublicLayout from '../../Layouts/PublicLayout';

const fade = (delay = 0) => ({
    initial: { opacity: 0, y: 20 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.4, delay },
});

export default function Contato() {
    return (
        <PublicLayout active="Contato">
            {/* Page header */}
            <section className="pub-page-header">
                <div className="pub-container">
                    <h1>Entre em Contato</h1>
                    <p>Estamos à disposição para atender você e esclarecer suas dúvidas</p>
                </div>
            </section>

            <section className="pub-contact-section">
                <div className="pub-container">
                    <div className="pub-contact-grid">
                        {/* Info cards */}
                        <motion.div className="pub-contact-info" {...fade(0)}>
                            <h2>Informações de Contato</h2>
                            <div className="pub-info-cards">
                                <div className="pub-info-card">
                                    <div className="pub-info-icon">📍</div>
                                    <div className="pub-info-content">
                                        <h3>Endereço</h3>
                                        <p>Dr. Newton Pires, 251<br />Centro, Formiga - MG, 35570-000</p>
                                    </div>
                                </div>
                                <div className="pub-info-card">
                                    <div className="pub-info-icon">📞</div>
                                    <div className="pub-info-content">
                                        <h3>Telefone</h3>
                                        <p>(37) 99843-7455</p>
                                    </div>
                                </div>
                                <div className="pub-info-card">
                                    <div className="pub-info-icon">✉</div>
                                    <div className="pub-info-content">
                                        <h3>E-mail</h3>
                                        <p>clinicadeboraalves@gmail.com</p>
                                    </div>
                                </div>
                                <div className="pub-info-card">
                                    <div className="pub-info-icon">⏱</div>
                                    <div className="pub-info-content">
                                        <h3>Horário de Funcionamento</h3>
                                        <p>Segunda a Sexta: 9h às 19h</p>
                                        <p>Sábados: 9h às 15h</p>
                                    </div>
                                </div>
                                <div className="pub-info-card">
                                    <div className="pub-info-content">
                                        <h3>Redes Sociais</h3>
                                        <div className="pub-social-icons" style={{ marginTop: '0.5rem' }}>
                                            <a href="https://www.instagram.com/esteticadebora.alves" target="_blank" rel="noreferrer" className="pub-social-icon"><FaInstagram /></a>
                                            <a href="https://www.facebook.com/profile.php?id=100065215474255" target="_blank" rel="noreferrer" className="pub-social-icon"><FaFacebook /></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </motion.div>

                        {/* Contact form (submits directly to FormSubmit.co — not Inertia) */}
                        <motion.div className="pub-form-container" {...fade(0.1)}>
                            <h2>Envie uma Mensagem</h2>
                            <form
                                action="https://formsubmit.co/augustoocastrorev@gmail.com"
                                method="POST"
                                className="pub-contact-form"
                            >
                                <input type="hidden" name="_captcha" value="false" />
                                <input type="hidden" name="_next" value="http://127.0.0.1:8000/obrigado" />

                                <div className="pub-form-grid">
                                    <div className="pub-form-group">
                                        <label htmlFor="name">Nome</label>
                                        <input type="text" id="name" name="name" placeholder="Seu nome completo" required />
                                    </div>
                                    <div className="pub-form-group">
                                        <label htmlFor="email">E-mail</label>
                                        <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required />
                                    </div>
                                </div>
                                <div className="pub-form-group">
                                    <label htmlFor="phone">Telefone (opcional)</label>
                                    <input type="tel" id="phone" name="phone" placeholder="(00) 00000-0000" />
                                </div>
                                <div className="pub-form-group">
                                    <label htmlFor="message">Mensagem</label>
                                    <textarea id="message" name="message" placeholder="Como podemos ajudar?" rows={5} required />
                                </div>
                                <button type="submit" className="pub-btn pub-btn-primary" style={{ alignSelf: 'flex-start' }}>
                                    Enviar mensagem
                                </button>
                            </form>
                        </motion.div>
                    </div>
                </div>
            </section>

            {/* Map */}
            <section className="pub-map-section">
                <div className="pub-container">
                    <h2>Como Chegar</h2>
                    <div className="pub-map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3750.5701063456775!2d-45.4275286!3d-20.458945499999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xa0ad639375555f%3A0x4e834beabe9e9271!2sR.%20Dr.%20Newton%20Pires%2C%20251%20-%20Centro%2C%20Formiga%20-%20MG%2C%2035570-000!5e0!3m2!1spt-BR!2sbr!4v1714453015451!5m2!1spt-BR!2sbr"
                            width="100%"
                            height="450"
                            style={{ border: 0 }}
                            allowFullScreen
                            loading="lazy"
                            referrerPolicy="no-referrer-when-downgrade"
                            title="Localização da Débora Alves Centro Estética"
                        />
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
