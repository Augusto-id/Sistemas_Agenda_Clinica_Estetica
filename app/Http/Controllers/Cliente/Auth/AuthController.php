<?php

namespace App\Http\Controllers\Cliente\Auth;

use App\Http\Controllers\Cliente\ClienteController;
use App\Models\Cliente\Cliente;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends ClienteController
{
    public function login()
    {
        return Inertia::render('Cliente/Login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate(
            [
                'text_username' => 'required|email',
                'text_password' => 'required|min:6|max:16',
            ],
            [
                'text_username.required' => 'O Nome de Usuário é obrigatório',
                'text_username.email' => 'O Nome de Usuário deve ser um email válido',
                'text_password.required' => 'A Senha é obrigatória',
                'text_password.min' => 'A Senha deve ter pelo menos :min caracteres',
                'text_password.max' => 'A Senha deve ter no máximo :max caracteres',
            ]
        );

        $usuario = $request->input('text_username');
        $senhaUsuario = $request->input('text_password');

        $cliente = Cliente::where('nome_usuario', $usuario)->first();

        if (!$cliente) {
            return redirect()->back()->withInput()->with('loginError', 'Nome de Usuário ou Senha incorretos.');
        }

        if (!password_verify($senhaUsuario, $cliente->senha)) {
            return redirect()->back()->withInput()->with('loginError', 'Nome de Usuário ou Senha incorretos.');
        }

        $cliente->ultimo_login = now();
        $cliente->save();

        session([
            'user' => [
                'id' => $cliente->id,
                'nome_usuario' => $cliente->nome_usuario,
            ],
        ]);

        return redirect()->route('cliente.agenda');
    }

    public function register()
    {
        return Inertia::render('Cliente/Register');
    }

    public function registerSubmit(Request $request)
    {
        $request->validate(
            [
                'nome_completo'          => 'required|string|max:255',
                'telefone'               => 'required|string|max:20',
                'email'                  => 'required|email|unique:cliente,nome_usuario',
                'senha'                  => 'required|min:6|max:32',
                'senha_confirmation'     => 'required|same:senha',
            ],
            [
                'nome_completo.required'      => 'O nome completo é obrigatório.',
                'telefone.required'           => 'O telefone é obrigatório.',
                'email.required'              => 'O e-mail é obrigatório.',
                'email.email'                 => 'Informe um e-mail válido.',
                'email.unique'                => 'Este e-mail já está cadastrado.',
                'senha.required'              => 'A senha é obrigatória.',
                'senha.min'                   => 'A senha deve ter pelo menos :min caracteres.',
                'senha_confirmation.required' => 'Confirme a senha.',
                'senha_confirmation.same'     => 'As senhas não conferem.',
            ]
        );

        $cliente = Cliente::create([
            'nome_usuario'  => $request->input('email'),
            'nome_completo' => $request->input('nome_completo'),
            'telefone'      => $request->input('telefone'),
            'senha'         => bcrypt($request->input('senha')),
        ]);

        session([
            'user' => [
                'id'           => $cliente->id,
                'nome_usuario' => $cliente->nome_usuario,
            ],
        ]);

        return redirect()->route('cliente.agenda')->with('success', 'Cadastro realizado! Bem-vinda à Clínica Débora Alves.');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login');
    }
}
