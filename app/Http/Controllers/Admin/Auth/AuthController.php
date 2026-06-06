<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Admin\AdminController;
use App\Models\Admin\Usuario;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends AdminController
{
    public function login()
    {
        return Inertia::render('Admin/Login');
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

        $nomeUsuario = $request->input('text_username');
        $senhaUsuario = $request->input('text_password');

        $usuario = Usuario::where('nome_usuario', $nomeUsuario)->first();

        if (!$usuario) {
            return redirect()->back()->withInput()->with('loginError', 'Nome de Usuário ou Senha incorretos.');
        }

        if (!password_verify($senhaUsuario, $usuario->senha)) {
            return redirect()->back()->withInput()->with('loginError', 'Nome de Usuário ou Senha incorretos.');
        }

        $usuario->ultimo_login = now();
        $usuario->save();

        session([
            'admin' => [
                'id' => $usuario->id,
                'nome_usuario' => $usuario->nome_usuario,
            ],
        ]);

        return redirect()->route('admin.agenda');
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect()->route('admin.login');
    }
}
