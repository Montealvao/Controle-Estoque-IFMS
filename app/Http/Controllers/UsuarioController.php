<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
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
        return view('auth.cadastro');
    }

    public function store(UsuarioRequest $request)
    {
        try {
            $this->usuarioService->create($request->validated());
            return redirect()->route('login')
                ->with('success', 'Usuário cadastrado com sucesso.');
        } catch(Exception e){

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
