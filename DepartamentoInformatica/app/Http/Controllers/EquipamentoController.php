<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipamentoController extends Controller
{
    /**
     * Lista de equipamentos, com pesquisa por texto, categoria e estado.
     */
    public function index(Request $request)
    {
        $pesquisa = $request->query('q');
        $idCategoria = $request->query('categoria');
        $estado = $request->query('estado');

        $equipamentos = Equipamento::with('categoria')
            // Texto: procura no nome, no código ou na localização
            ->when($pesquisa, function ($q) use ($pesquisa) {
                $q->where(function ($q) use ($pesquisa) {
                    $q->where('nome', 'like', "%{$pesquisa}%")
                        ->orWhere('codigo', 'like', "%{$pesquisa}%")
                        ->orWhere('localizacao', 'like', "%{$pesquisa}%");
                });
            })
            ->when($idCategoria, fn ($q) => $q->where('id_categoria', $idCategoria))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderBy('nome')
            ->get();

        return view('equipamentos.index', [
            'equipamentos' => $equipamentos,
            'categorias' => Categoria::orderBy('nome')->get(),
            'estados' => Equipamento::ESTADOS,
            'pesquisa' => $pesquisa,
            'idCategoria' => $idCategoria,
            'estado' => $estado,
        ]);
    }

    /**
     * Rota /equipamentos/gerir: leva à mesma lista, onde o Gestor/Administrador
     */
    public function gerir()
    {
        return redirect()->route('equipamentos.index');
    }

    /**
     * Formulário para criar um equipamento novo.
     */
    public function create()
    {
        return view('equipamentos.create', [
            'equipamento' => new Equipamento(),
            'categorias' => Categoria::orderBy('nome')->get(),
            'estados' => Equipamento::ESTADOS,
        ]);
    }

    /**
     * Grava o equipamento novo.
     */
    public function store(Request $request)
    {
        Equipamento::create($this->validar($request));

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento criado com sucesso.');
    }

    /**
     * Detalhe de um equipamento.
     */
    public function show(Equipamento $equipamento)
    {
        $equipamento->load('categoria');

        return view('equipamentos.show', compact('equipamento'));
    }

    /**
     * Formulário para editar um equipamento.
     */
    public function edit(Equipamento $equipamento)
    {
        return view('equipamentos.edit', [
            'equipamento' => $equipamento,
            'categorias' => Categoria::orderBy('nome')->get(),
            'estados' => Equipamento::ESTADOS,
        ]);
    }

    /**
     * Grava as alterações.
     */
    public function update(Request $request, Equipamento $equipamento)
    {
        $equipamento->update($this->validar($request, $equipamento));

        return redirect()->route('equipamentos.show', $equipamento)
            ->with('success', 'Equipamento atualizado com sucesso.');
    }

    /**
     * Apaga o equipamento. A rota já só deixa passar Gestor ou Administrador.
     */
    public function destroy(Equipamento $equipamento)
    {
        // Não deixa apagar um equipamento que ainda tem reservas
        if ($equipamento->reservas()->exists()) {
            return redirect()->route('equipamentos.index')
                ->with('error', 'Não é possível eliminar: o equipamento tem reservas associadas.');
        }

        $equipamento->delete();

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento eliminado com sucesso.');
    }

    /**
     * Regras de validação partilhadas por store e update.
     */
    private function validar(Request $request, ?Equipamento $equipamento = null): array
    {
        return $request->validate([
            'codigo' => [
                'required', 'string', 'max:50',
                Rule::unique('equipamentos', 'codigo')->ignore($equipamento?->id_equipamento, 'id_equipamento'),
            ],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'estado' => ['required', Rule::in(Equipamento::ESTADOS)],
            'localizacao' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
        ], [
            'codigo.unique' => 'Já existe um equipamento com este código.',
        ]);
    }
}
