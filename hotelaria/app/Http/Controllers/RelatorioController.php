<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hospedagem;
use App\Models\HospedagemConsumo;
use Barryvdh\DomPDF\Facade\Pdf; // Para gerar PDFs futuramente

class RelatorioController extends Controller
{
    /**
     * Exibe a tela de filtros de relatórios
     */
    public function index()
    {
        return view('relatorios');
    }

    /**
     * Gera os dados do relatório com base em filtros (Datas e Situação)
     */
    public function gerar(Request $request)
    {
        $request->validate([
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
        ]);

        // Busca hospedagens no período com os dados do hóspede e quarto (Eager Loading)
        $dados = Hospedagem::with(['cliente', 'quarto'])
            ->whereBetween('data_checkin', [$request->data_inicio, $request->data_fim])
            ->when($request->situacao, function ($query, $situacao) {
                return $query->where('situacao', $situacao);
            })
            ->get();

        // Calcula o faturamento total do período selecionado
        $faturamentoTotal = $dados->sum('total');

        return response()->json([
            'success' => true,
            'data' => $dados,
            'faturamento' => $faturamentoTotal
        ]);
    }

    /**
     * Exemplo de como converter seu gerar_relatorio_pdf.php no Laravel
     */
    public function exportarPdf(Request $request)
    {
        $dados = Hospedagem::with(['cliente'])
            ->whereBetween('created_at', [$request->inicio, $request->fim])
            ->get();

        $pdf = Pdf::loadView('pdf.relatorio_financeiro', compact('dados'));
        
        return $pdf->download('relatorio-hotelaria.pdf');
    }
}