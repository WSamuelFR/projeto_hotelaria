<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quarto;
use App\Models\Reserva;
use App\Models\Hospedagem;

class LobbyController extends Controller
{
    /**
     * Exibe o painel principal (Lobby)
     */
    public function getLobbyData(Request $request)
    {
        $search = $request->query('search');
        $statusHosp = $request->query('status', 'ativa');
        $reservaStatus = $request->query('reservaStatus', 'pendente');

        // 1. Buscar Cadastros com filtro de busca
        $cadastros = \App\Models\Cadastro::when($search, function ($query, $search) {
            return $query->where('full_name', 'like', "%{$search}%")
                ->orWhere('cpf_cnpj', 'like', "%{$search}%");
        })->get();

        // 2. Buscar Quartos (com lógica de hóspede atual se estiver ocupado)
        $quartos = \App\Models\Quarto::all()->map(function ($quarto) {
            // Se o quarto está ocupado, tenta achar o nome do hóspede
            $hospedagem = \App\Models\Hospedagem::where('quarto', $quarto->quarto_id)
                ->where('situacao', 'ativa')
                ->with('cliente')
                ->first();

            return [
                'quarto_id' => $quarto->quarto_id,
                'numero' => $quarto->numero,
                'room_type' => $quarto->room_type,
                'room_status' => $quarto->room_status,
                'clean_status' => $quarto->clean_status,
                'status_display' => $quarto->room_status,
                'status_principal' => $quarto->room_status,
                'cliente_atual' => $hospedagem ? $hospedagem->cliente->full_name : null
            ];
        });

        // 3. Buscar Reservas filtradas
        $reservas = \App\Models\Reserva::with('cliente')
            ->when($reservaStatus != 'todas', function ($query) use ($reservaStatus) {
                return $query->where('situacao', $reservaStatus);
            })
            ->get();

        // 4. Buscar Hospedagens filtradas
        $hospedagens = \App\Models\Hospedagem::with(['cliente', 'quarto'])
            ->when($statusHosp != 'todas', function ($query) use ($statusHosp) {
                return $query->where('situacao', $statusHosp);
            })
            ->get();

        return response()->json([
            'success' => true,
            'cadastros' => $cadastros,
            'quartos' => $quartos,
            'reservas' => $reservas,
            'hospedagens' => $hospedagens
        ]);
    }
}
