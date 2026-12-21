<?php

namespace App\Http\Controllers;

use App\Services\CategoriaService;
use App\Models\Categoria;
use App\Http\Requests\CategoriaRequest;


class CategoriaController extends Controller
{
    public function __construct(
        private CategoriaService $categoriaService
    ) {
    }

    public function index()
    {
        $categorias = Categoria::orderBy('nome')->paginate(10);
        return view('admin.categorias.index', compact('categorias'));
    }


    public function create()
    {
        return view('admin.categorias.create');
    }


    public function store(CategoriaRequest $request)
    {
        $this->categoriaService->create($request->validated());
        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoria cadastrada com sucesso.');
    }

    public function edit(int $id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('admin.categorias.edit', compact('categoria'));
    }


    public function update(CategoriaRequest $request, int $id)
    {
        $this->categoriaService->update($request->validated(), $id);
        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoria editada com sucesso.');
    }



    public function destroy(int $id)
    {
        $this->categoriaService->delete($id);
        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoria excluída com sucesso.');
    }
}
