<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    public function index()
    {
        $estados = Estado::with('cidades')->paginate(10);

        return view('estados.index', compact('estados'));
    }

    public function create()
    {
        return view('estados.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'sigla' => ['required', 'string', 'max:2'],
        ]);

        Estado::create($request->all());

        return redirect()->route('estados.index')
            ->with('success', 'Estado cadastrado com sucesso!');
    }

    public function edit(Estado $estado)
    {
        return view('estados.edit', compact('estado'));
    }

    public function update(Request $request, Estado $estado)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'sigla' => ['required', 'string', 'max:2'],
        ]);

        $estado->update($request->all());

        return redirect()->route('estados.index')
            ->with('success', 'Estado atualizado com sucesso!');
    }

    public function destroy(Estado $estado)
    {
        $estado->delete();

        return redirect()->route('estados.index')
            ->with('success', 'Estado excluído com sucesso!');
    }
}
