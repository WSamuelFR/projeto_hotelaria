<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cadastro;
use App\Models\Endereco;
use App\Models\SistemaLog;
use Illuminate\Support\Facades\DB;

class CadastroController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validação (O Laravel faz isso de forma muito limpa)
        $validated = $request->validate([
            'email' => 'required|email|unique:cadastro,email',
            'phone' => 'required',
            'full_name' => 'required_if:tipo,hospede',
            'cpf_cnpj' => 'required|unique:cadastro,cpf_cnpj',
        ]);

        try {
            // Usamos Transaction para garantir que ou salva tudo ou não salva nada
            return DB::transaction(function () use ($request) {
                
                // 2. Salvar Endereço primeiro
                $endereco = Endereco::create([
                    'current_country' => $request->current_country,
                    'state' => $request->state,
                    'city' => $request->city,
                    'neighborhood' => $request->neighborhood,
                    'street' => $request->street,
                    'address_number' => $request->address_number,
                    'cep' => $request->cep,
                ]);

                // 3. Salvar Cadastro vinculado ao endereço
                $cadastro = Cadastro::create([
                    'endereco' => $endereco->endereco_id,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'full_name' => $request->full_name,
                    'cpf_cnpj' => $request->cpf_cnpj,
                    'rg' => $request->rg,
                    'birth_date' => $request->birth_date,
                    'gender' => $request->gender,
                    'ethnicity' => $request->ethnicity,
                ]);

                // 4. Registrar Log (Substituindo seu LoggerModel manual)
                SistemaLog::create([
                    'cadastro_id' => $cadastro->cadastro_id,
                    'acao' => 'NOVO_CADASTRO',
                    'detalhes' => "Cliente {$cadastro->full_name} cadastrado via Laravel.",
                    'ip_origem' => $request->ip(),
                ]);

                return response()->json([
                    'success' => true, 
                    'message' => 'Cadastro realizado com sucesso!',
                    'id' => $cadastro->cadastro_id
                ]);
            });

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Erro ao cadastrar: ' . $e->getMessage()
            ], 500);
        }
    }
}