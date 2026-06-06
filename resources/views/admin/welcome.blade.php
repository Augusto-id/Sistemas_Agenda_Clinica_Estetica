@extends('admin.layouts.main_layout')

@section('content')
    <div class="page-container">
        <div class="card">
            <h1>Área administrativa</h1>
            @if(session()->has('admin'))
                <p>Olá, administrador <strong>{{ session('admin')['nome_usuario'] }}</strong>.</p>
                <p style="font-size:0.95rem;color:var(--rosa-texto);">Você está no painel de gestão da clínica.</p>
                <a href="{{ route('admin.agenda') }}" class="btn btn-primary">Abrir Agenda Admin</a>
            @else
                <p>Bem-vindo ao painel administrativo.</p>
                <a href="{{ url('/admin/login') }}" class="btn btn-primary">Entrar como administrador</a>
            @endif
        </div>
    </div>
@endsection
