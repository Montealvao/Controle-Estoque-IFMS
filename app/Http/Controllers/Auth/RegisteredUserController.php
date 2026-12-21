<?php

namespace App\Http\Controllers\Auth;

use App\Enums\EPapel;
use App\Http\Controllers\Controller;
use App\Http\Requests\CadastroUsuarioRequest;
use App\Models\Papel;
use App\Services\UsuarioService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(
        private UsuarioService $usuarioService
    ) {
    }

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $papeis = Papel::whereIn('nome', EPapel::valoresPublicos())->get();

        return view('auth.cadastro', compact('papeis'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(CadastroUsuarioRequest $request): RedirectResponse
    {
        $usuario = $this->usuarioService->create($request->validated());

        event(new Registered($usuario));

        Auth::login($usuario);

        return redirect()->route('produtos.index')
            ->with('success', 'Usuário cadastrado com sucesso.');
    }
}
