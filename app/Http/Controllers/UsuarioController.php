<?php

namespace App\Http\Controllers;

use App\Enums\EPapel;
use App\Http\Requests\CadastroUsuarioRequest;
use App\Http\Requests\UsuarioRequest;
use App\Models\Papel;
use App\Models\Usuario;
use App\Services\UsuarioService;
use Exception;

class UsuarioController extends Controller
{
    public function __construct(
        private UsuarioService $usuarioService
    ) {
    }

    public function create()
    {
        $papeis = Papel::whereIn('nome', EPapel::valoresPublicos())->get();

        return view('auth.cadastro', compact('papeis'));
    }

    public function store(CadastroUsuarioRequest $request)
    {
        try {
            $this->usuarioService->create($request->validated());
            return redirect()->route('login')
                ->with('success', 'Usuário cadastrado com sucesso.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', '...');
        }
    }

    public function edit(int $id)
    {
        $usuario = Usuario::findOrFail($id);

        return view('', compact('usuario'));
    }

    public function update(UsuarioRequest $request, int $id)
    {
        $this->usuarioService->update($request->validated(), $id);
        return redirect()->route('')
            ->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(int $id)
    {
        $this->usuarioService->delete($id);

        return redirect()->route('')
            ->with('success', 'Usuário removido com sucesso.');
    }
}
