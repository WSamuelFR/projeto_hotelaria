<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Quarto;
use App\Models\Cadastro;
use Illuminate\Support\Facades\DB;

class ReservaController extends Controller
{
    /**
     * Lista todas as reservas (Equivalente ao seu leitura_reserva.php)
     */
    public function index()
    {
        // O Laravel já traz os dados do cliente e do quarto automaticamente com 'with'
        $reservas = Reserva::with(['cliente'])->orderBy('data_checkin', 'asc')->get();
        return view('reserva', compact('reservas'));
    }

    /**
     * Salva uma nova reserva (Equivalente ao seu reserva_process.php)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cadastro' => 'required|exists:cadastro,cpf_cnpj',
            'quarto' => 'required|exists:quarto,numero',
            'data_checkin' => 'required|date|after_or_equal:today',
            'data_checkout' => 'required|date|after:data_checkin',
        ]);

        try {
            // Verifica se o quarto já está ocupado no período selecionado
            $conflito = Reserva::where('quarto', $request->quarto)
                ->where('situacao', 'pendente')
                ->where(function ($query) use ($request) {
                    $query->whereBetween('data_checkin', [$request->data_checkin, $request->data_checkout])
                          ->orWhereBetween('data_checkout', [$request->data_checkin, $request->data_checkout]);
                })->exists();

            if ($conflito) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Este quarto já possui uma reserva para este período.'
                ], 422);
            }

            $reserva = Reserva::create([
                'cadastro' => $request->cadastro,
                'quarto' => $request->quarto,
                'data_checkin' => $request->data_checkin,
                'data_checkout' => $request->data_checkout,
                'situacao' => 'pendente'
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'Reserva nº ' . $reserva->reserva_id . ' realizada!'
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Cancela uma reserva (Equivalente ao seu excluir_reserva_process.php)
     */
    public function destroy($id)
    {
        $reserva = Reserva::findOrFail($id);
        $reserva->update(['situacao' => 'cancelado']);
        
        return response()->json(['success' => true, 'message' => 'Reserva cancelada!']);
    }
}