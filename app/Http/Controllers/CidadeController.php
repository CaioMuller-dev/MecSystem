<?php

namespace App\Http\Controllers;

use App\Models\Cidade;
use App\Models\Estado;
use Illuminate\Http\Request;

class CidadeController extends Controller
{
    public function index()
    {
        $cidades = Cidade::with(['estado', 'clientes'])->paginate(10);

        return view('cidades.index', compact('cidades'));
    }

    public function create()
    {
        $estados = Estado::all();

        return view('cidades.create', compact('estados'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'estado_id' => ['required', 'exists:estados,id'],
        ]);

        Cidade::create($request->all());

        return redirect()->route('cidades.index')
            ->with('success', 'Cidade cadastrada com sucesso!');
    }


    public function edit(Cidade $cidade)
    {
        $estados = Estado::all();

        return view('cidades.edit', compact('cidade', 'estados'));
    }

    public function update(Request $request, Cidade $cidade)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'estado_id' => ['required', 'exists:estados,id'],
        ]);

        $cidade->update($request->all());

        return redirect()->route('cidades.index')
            ->with('success', 'Cidade atualizada com sucesso!');
    }

    public function destroy(Cidade $cidade)
    {
        $cidade->delete();

        return redirect()->route('cidades.index')
            ->with('success', 'Cidade excluída com sucesso!');
    }
}
