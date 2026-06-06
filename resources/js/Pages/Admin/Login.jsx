import { useForm, usePage } from '@inertiajs/react';
import { motion } from 'framer-motion';

export default function AdminLogin() {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors } = useForm({
        text_username: '',
        text_password: '',
    });

    function submit(e) {
        e.preventDefault();
        post('/admin/loginSubmit');
    }

    return (
        <div className="login-page">
            <motion.div
                className="login-card"
                initial={{ opacity: 0, y: 24 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.4, ease: 'easeOut' }}
            >
                <div className="login-logo">
                    <div className="login-logo-icon" style={{ background: 'linear-gradient(135deg, #8B5E5E, #5C3030)' }}>A</div>
                    <div className="login-clinic-name">Centro Estética<br />Debora Alves</div>
                    <div className="login-subtitle" style={{ color: '#B68D8D' }}>Painel Administrativo</div>
                </div>

                {flash?.loginError && (
                    <div className="alert alert-error mb-4">{flash.loginError}</div>
                )}

                <form onSubmit={submit} noValidate>
                    <div className="form-group mb-4">
                        <label className="form-label">E-mail</label>
                        <input
                            type="email"
                            className="form-input"
                            placeholder="admin@clinica.com"
                            value={data.text_username}
                            onChange={e => setData('text_username', e.target.value)}
                            autoFocus
                        />
                        {errors.text_username && <span className="form-error">{errors.text_username}</span>}
                    </div>

                    <div className="form-group mb-6">
                        <label className="form-label">Senha</label>
                        <input
                            type="password"
                            className="form-input"
                            placeholder="••••••••"
                            value={data.text_password}
                            onChange={e => setData('text_password', e.target.value)}
                        />
                        {errors.text_password && <span className="form-error">{errors.text_password}</span>}
                    </div>

                    <motion.button
                        type="submit"
                        className="btn btn-primary btn-full btn-lg"
                        style={{ background: 'linear-gradient(135deg, #B68D8D 0%, #8B5E5E 100%)' }}
                        disabled={processing}
                        whileTap={{ scale: 0.98 }}
                    >
                        {processing ? 'Entrando...' : 'Entrar como Admin'}
                    </motion.button>
                </form>

                <p style={{ textAlign: 'center', marginTop: '1.5rem', fontSize: '0.8rem', color: 'var(--color-text-muted)' }}>
                    <a href="/login" style={{ color: 'var(--color-rose-dark)', fontWeight: 600 }}>
                        ← Área do Cliente
                    </a>
                </p>
            </motion.div>
        </div>
    );
}
