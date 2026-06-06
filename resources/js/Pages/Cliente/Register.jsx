import { useForm, usePage, Link } from '@inertiajs/react';
import { motion } from 'framer-motion';

export default function Register() {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors } = useForm({
        nome_completo: '',
        telefone: '',
        email: '',
        senha: '',
        senha_confirmation: '',
    });

    function submit(e) {
        e.preventDefault();
        post('/register');
    }

    return (
        <div className="login-page">
            <motion.div
                className="login-card"
                style={{ maxWidth: 480 }}
                initial={{ opacity: 0, y: 24 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.4, ease: 'easeOut' }}
            >
                <div className="login-logo">
                    <div className="login-logo-icon">C</div>
                    <div className="login-clinic-name">Centro Estética<br />Debora Alves</div>
                    <div className="login-subtitle">Criar conta</div>
                </div>

                {flash?.loginError && (
                    <div className="alert alert-error mb-4">{flash.loginError}</div>
                )}

                <form onSubmit={submit} noValidate>
                    <div className="form-group mb-4">
                        <label className="form-label">Nome completo</label>
                        <input
                            type="text"
                            className="form-input"
                            placeholder="Seu nome completo"
                            value={data.nome_completo}
                            onChange={e => setData('nome_completo', e.target.value)}
                            autoFocus
                        />
                        {errors.nome_completo && <span className="form-error">{errors.nome_completo}</span>}
                    </div>

                    <div className="form-group mb-4">
                        <label className="form-label">Telefone / WhatsApp</label>
                        <input
                            type="tel"
                            className="form-input"
                            placeholder="(37) 99999-0000"
                            value={data.telefone}
                            onChange={e => setData('telefone', e.target.value)}
                        />
                        {errors.telefone && <span className="form-error">{errors.telefone}</span>}
                    </div>

                    <div className="form-group mb-4">
                        <label className="form-label">E-mail (será seu login)</label>
                        <input
                            type="email"
                            className="form-input"
                            placeholder="seu@email.com"
                            value={data.email}
                            onChange={e => setData('email', e.target.value)}
                        />
                        {errors.email && <span className="form-error">{errors.email}</span>}
                    </div>

                    <div className="form-grid-2" style={{ marginBottom: '1.5rem' }}>
                        <div className="form-group">
                            <label className="form-label">Senha</label>
                            <input
                                type="password"
                                className="form-input"
                                placeholder="Mín. 6 caracteres"
                                value={data.senha}
                                onChange={e => setData('senha', e.target.value)}
                            />
                            {errors.senha && <span className="form-error">{errors.senha}</span>}
                        </div>
                        <div className="form-group">
                            <label className="form-label">Confirmar senha</label>
                            <input
                                type="password"
                                className="form-input"
                                placeholder="Repita a senha"
                                value={data.senha_confirmation}
                                onChange={e => setData('senha_confirmation', e.target.value)}
                            />
                            {errors.senha_confirmation && <span className="form-error">{errors.senha_confirmation}</span>}
                        </div>
                    </div>

                    <motion.button
                        type="submit"
                        className="btn btn-primary btn-full btn-lg"
                        disabled={processing}
                        whileTap={{ scale: 0.98 }}
                    >
                        {processing ? 'Cadastrando...' : 'Criar conta'}
                    </motion.button>
                </form>

                <p style={{ textAlign: 'center', marginTop: '1.5rem', fontSize: '0.85rem', color: 'var(--color-text-muted)' }}>
                    Já tem conta?{' '}
                    <Link href="/login" style={{ color: 'var(--color-rose-dark)', fontWeight: 600 }}>
                        Fazer login
                    </Link>
                </p>
            </motion.div>
        </div>
    );
}
