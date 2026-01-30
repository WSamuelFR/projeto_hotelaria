<?php

namespace App\Http\Controllers;

use App\Models\Quarto;
use Illuminate\Http\Request;

class QuartoController extends Controller
{
    // Listar quartos (Equivalente ao seu leitura_quarto.php)
    public function index()
    {
        $quartos = Quarto::all();
        return view('quarto', compact('quartos'));
    }

    // Salvar novo quarto (Equivalente ao seu quarto_process.php)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|integer|unique:quarto,numero',
            'room_type' => 'required|in:ar-condicionado,ventilador',
            'bed_quantity' => 'required|in:single,duplo,triplo,quaduplo',
        ]);

        Quarto::create([
            'numero' => $request->numero,
            'room_type' => $request->room_type,
            'bed_quantity' => $request->bed_quantity,
            'room_status' => 'livre',
            'clean_status' => 'limpo',
        ]);

        return response()->json(['success' => true, 'message' => 'Quarto cadastrado com sucesso!']);
    }

    // Buscar dados de um quarto específico (Para preencher o modal de edição)
    public function edit($id)
    {
        $quarto = Quarto::findOrFail($id);
        return response()->json($quarto);
    }

    // Atualizar dados do quarto (Equivalente ao seu edicao_quarto_process.php)
    public function update(Request $request, $id)
    {
        $quarto = Quarto::findOrFail($id);
        
        $quarto->update($request->only([
            'room_type', 
            'room_status', 
            'clean_status', 
            'bed_quantity'
        ]));

        return response()->json(['success' => true, 'message' => 'Quarto atualizado!']);
    }
}