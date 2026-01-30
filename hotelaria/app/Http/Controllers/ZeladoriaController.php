<?php

namespace App\Http\Controllers;

use App\Models\Quarto;
use Illuminate\Http\Request;

class ZeladoriaController extends Controller
{
    /**
     * Exibe o painel de limpeza (Equivalente à sua zeladoria.php)
     */
    public function index()
    {
        // Busca apenas os quartos que estão sujos ou em manutenção
        $quartosSujos = Quarto::where('clean_status', 'sujo')->get();
        return view('zeladoria', compact('quartosSujos'));
    }

    /**
     * Marca o quarto como limpo (Equivalente ao seu zeladoria_process.php)
     */
    public function marcarComoLimpo($id)
    {
        $quarto = Quarto::findOrFail($id);
        $quarto->update(['clean_status' => 'limpo']);

        return response()->json(['success' => true, 'message' => "Quarto {$quarto->numero} está pronto para uso!"]);
    }
}