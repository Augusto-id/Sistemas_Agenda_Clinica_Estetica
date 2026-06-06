@extends('layouts.main_layout')

@section('content')
    <div class="page-container">
        <div class="card">
            <h1>{{ config('app.name') }}</h1>
            @if(session()->has('user'))
                <p>Olá, <strong>{{ session('user')['nome_usuario'] }}</strong>.</p>
                <div class="row">
                    <a href="{{ route('cliente.agenda') }}" class="btn btn-primary">Ver Agenda</a>
                    <a href="{{ route('cliente.meus-agendamentos') }}" class="btn btn-outline">Meus Agendamentos</a>
                </div>
            @else
                <p>Bem-vindo à área do cliente.</p>
                <a href="{{ url('/login') }}" class="btn btn-primary">Entrar</a>
            @endif
        </div>
    </div>
@endsection
