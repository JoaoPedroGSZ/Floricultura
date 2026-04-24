<?php

namespace App\Http\Controllers;

use App\Models\Flor;
use Illuminate\Http\Request;

class FloresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('flores.index', [
            'flores' => Flor::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return  view('flores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string|max:255',
            'cor' => 'required|string|max:255',
            'fornecedor' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'quantidade' => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
        ]);

        Flor::create($dados);
        return redirect()->route('flores.index')->with('success', 'Flor criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Flor $flor)
    {
        
        return view('flores.edit', compact('flor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Flor $flor)
    {
       

        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string|max:255',
            'cor' => 'required|string|max:255',
            'fornecedor' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'quantidade' => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
        ]);

        $flor->update($request->all());
        return redirect()->route('flores.index')->with('success', 'Flor atualizada com sucesso!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flor $flor)
    {
        $flor = Flor::findOrFail($flor->id);
        $flor->delete();
        return redirect()->route('flores.index')->with('success', 'Flor excluída com sucesso!');
    }
}
