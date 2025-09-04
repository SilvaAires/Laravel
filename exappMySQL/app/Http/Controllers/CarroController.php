<?php

namespace App\Http\Controllers;

use App\Models\Carro;
use App\Models\Pessoa;
use Illuminate\Http\Request;

class CarroController extends Controller
{
    public function index()
    {
        $carros = Carro::with('pessoa')->get();
        return view('carros.index', compact('carros'));
    }

    public function create()
    {
        $pessoas = Pessoa::all();
        return view('carros.create', compact('pessoas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|unique:carros',
            'modelo' => 'required',
            'pessoa_id' => 'required|exists:pessoas,id',
        ]);

        Carro::create($request->all());

        return redirect()->route('carros.index')->with('success', 'Carro cadastrado com sucesso!');
    }

    public function edit(Carro $carro)
    {
        $pessoas = Pessoa::all();
        return view('carros.edit', compact('carro', 'pessoas'));
    }

    public function update(Request $request, Carro $carro)
    {
        $request->validate([
            'placa' => 'required|unique:carros,placa,'.$carro->id,
            'modelo' => 'required',
            'pessoa_id' => 'required|exists:pessoas,id',
        ]);

        $carro->update($request->all());

        return redirect()->route('carros.index')->with('success', 'Carro atualizado com sucesso!');
    }

    public function destroy(Carro $carro)
    {
        $carro->delete();
        return redirect()->route('carros.index')->with('success', 'Carro removido com sucesso!');
    }
}
