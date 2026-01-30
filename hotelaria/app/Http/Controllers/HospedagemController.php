<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hospedagem;
use App\Models\Quarto;
use App\Models\Reserva;
use App\Models\HospedagemConsumo;
use App\Models\Produto;
use Illuminate\Support\Facades\DB;

class HospedagemController extends Controller
{
    /**
     * Inicia uma nova hospedagem (Check-in)
     */
    public function store(Request $request)
    {
        $request->validate([
            'reserva_id' => 'nullable|exists:reserva,reserva_id',
            'quarto_id' => 'required|exists:quarto,quarto_id',
            'hospede_id' => 'required|exists:cadastro,cadastro_id',
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Cria a Hospedagem
            $hospedagem = Hospedagem::create([
                'reserva' => $request->reserva_id,
                'hospedes' => $request->hospede_id,
                'quarto' => $request->quarto_id,
                'data_checkin' => now(),
                'data_checkout' => $request->data_checkout,
                'total' => 0,
                'situacao' => 'ativa',
                'usuario_responsavel' => session('user_id'),
            ]);

            // 2. Atualiza o status do Quarto para Ocupado
            $quarto = Quarto::find($request->quarto_id);
            $quarto->update(['room_status' => 'ocupado']);

            // 3. Se veio de uma reserva, atualiza a reserva (opcional)
            if ($request->reserva_id) {
                Reserva::where('reserva_id', $request->reserva_id)->update(['situacao' => 'concluida']);
            }

            return response()->json(['success' => true, 'message' => 'Check-in realizado!']);
        });
    }

    /**
     * Adiciona consumo à hospedagem (Frigobar/Serviço)
     */
    public function adicionarConsumo(Request $request, $id)
    {
        $produto = Produto::findOrFail($request->produto_id);
        
        $consumo = HospedagemConsumo::create([
            'hospedagem_id' => $id,
            'hospede_id' => $request->hospede_id,
            'produto_id' => $request->produto_id,
            'quantidade' => $request->quantidade,
            'preco_unitario_pago' => $produto->preco_venda,
        ]);

        // Atualiza o estoque do produto
        $produto->decrement('estoque_atual', $request->quantidade);

        return response()->json(['success' => true, 'message' => 'Consumo registrado!']);
    }

    /**
     * Finaliza a hospedagem (Check-out)
     */
    public function checkout($id)
    {
        return DB::transaction(function () use ($id) {
            $hospedagem = Hospedagem::findOrFail($id);
            
            // Calcula total de consumos
            $totalConsumo = HospedagemConsumo::where('hospedagem_id', $id)
                ->sum(DB::raw('quantidade * preco_unitario_pago'));

            // Finaliza a hospedagem
            $hospedagem->update([
                'situacao' => 'encerrada',
                'total' => $totalConsumo, // Aqui você somaria com o valor da diária
                'data_checkout' => now()
            ]);

            // Libera o quarto e marca como SUJO para zeladoria
            Quarto::where('quarto_id', $hospedagem->quarto)->update([
                'room_status' => 'livre',
                'clean_status' => 'sujo'
            ]);

            return response()->json(['success' => true, 'message' => 'Check-out finalizado!']);
        });
    }
}