<?php


namespace App\Http\Controllers;

use App\Enums\EPapel;
use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByPerfil();
        }

        return view('auth.login');
    }

    public function login(AuthRequest $request)
    {
        $credentials = $request->validated();

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'E-mail ou senha inválidos.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectByPerfil();
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByPerfil()
    {
        $perfil = Auth::user()->papel->nome;

        if ($perfil === EPapel::ADMINISTRADOR) {
            return redirect()->route('admin.fornecedores.index');
        } else if ($perfil === EPapel::CLIENTE) {
            return redirect()->route('produtos.index');
        } else if ($perfil === EPapel::FORNECEDOR) {
            return redirect()->route('produtos.index');
        } else {
            Auth::logout();
        }

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Perfil de usuário inválido.',
            ]);
    }
}
