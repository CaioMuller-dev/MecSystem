<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cidade;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::with(['cidade', 'veiculos'])->paginate(10);

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        $cidades = Cidade::all();

        return view('clientes.create', compact('cidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'cpf_cnpj' => ['required', 'string', 'max:18'],
            'telefone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'cidade_id' => ['required', 'exists:cidades,id'],
        ]);

        Cliente::create($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function edit(Cliente $cliente)
    {
        $cidades = Cidade::all();

        return view('clientes.edit', compact('cliente', 'cidades'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'cpf_cnpj' => ['required', 'string', 'max:18'],
            'telefone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'cidade_id' => ['required', 'exists:cidades,id'],
        ]);

        $cliente->update($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente excluído com sucesso!');
    }
}
