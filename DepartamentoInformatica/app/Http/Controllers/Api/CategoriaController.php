<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        return CategoriaResource::collection(
            Categoria::withCount('equipamentos')->orderBy('nome')->get()
        );
    }

    public function store(StoreCategoriaRequest $request)
    {
        $categoria = Categoria::create($request->validated());

        return new CategoriaResource($categoria); // o Laravel responde 201 sozinho
    }

    public function show(Categoria $categoria)
    {
        return new CategoriaResource($categoria->loadCount('equipamentos'));
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update($request->validated());

        return new CategoriaResource($categoria);
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->equipamentos()->exists()) {
            return response()->json([
                'message' => 'A categoria tem equipamentos associados e não pode ser eliminada.',
            ], 409);
        }

        $categoria->delete();

        return response()->noContent(); // 204
    }
}
