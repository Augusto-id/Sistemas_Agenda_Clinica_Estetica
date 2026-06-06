@extends('admin.layouts.main_layout')

@section('content')
    <div class="login-container">
        <div class="login-card">
            @php
                $logoPath = file_exists(public_path('asset/images/logo.jpg')) ? 'asset/images/logo.jpg' : (file_exists(public_path('images/logo.jpg')) ? 'images/logo.jpg' : null);
            @endphp
            <div class="logo-container {{ $logoPath ? 'logo-row' : '' }}">
                @if($logoPath)
                    <img src="{{ asset($logoPath) }}" alt="{{ config('app.name') }}" class="logo">
                @endif
                <div>
                    <span class="logo-text">{{ config('app.name') }}</span>
                    <span class="admin-badge">Área do Administrador</span>
                </div>
            </div>
            <p class="text-center" style="margin-bottom:1rem;color:var(--rosa-texto);font-size:0.95rem;">Acesso restrito ao painel administrativo.</p>
            <form action="{{ url('/admin/loginSubmit') }}" method="POST" novalidate>
                @csrf
                <div class="campos-input">
                    <label for="text_username">Nome de Usuário</label>
                    <input type="email" name="text_username" id="text_username" required value="{{ old('text_username') }}">
                    @error('text_username')
                        <div class="aviso-erro">{{ $message }}</div>
                    @enderror
                </div>
                <div class="campos-input">
                    <label for="text_password">Senha</label>
                    <input type="password" name="text_password" id="text_password" required>
                    @error('text_password')
                        <div class="aviso-erro">{{ $message }}</div>
                    @enderror
                </div>
                <div class="botao-submit">
                    <button type="submit">LOGIN</button>
                </div>
            </form>
            @if(session('loginError'))
                <div class="alert-warning text-center">{{ session('loginError') }}</div>
            @endif
        </div>
    </div>
@endsection
