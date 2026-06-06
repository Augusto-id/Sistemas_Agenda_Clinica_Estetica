import { Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import PublicLayout from '../../Layouts/PublicLayout';

export default function Obrigado() {
    return (
        <PublicLayout>
            <section className="pub-obrigado">
                <motion.div
                    className="pub-obrigado-card"
                    initial={{ opacity: 0, scale: 0.95 }}
                    animate={{ opacity: 1, scale: 1 }}
                    transition={{ duration: 0.4 }}
                >
                    <div style={{ fontSize: '3rem', marginBottom: '1rem' }}>✅</div>
                    <h2>Mensagem Enviada!</h2>
                    <p>Obrigado pelo seu contato. Nossa equipe retornará para você em breve.</p>
                    <Link href="/" className="pub-btn pub-btn-outline">← Voltar ao início</Link>
                </motion.div>
            </section>
        </PublicLayout>
    );
}
