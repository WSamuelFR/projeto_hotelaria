<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Login;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Exibir a tela de login
    public function index()
    {
        return view('login'); // Criaremos essa view em Blade depois
    }

    // Processar o login (Equivalente ao seu login_process.php)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // No Laravel, tentamos autenticar usando o Guard
        // Como você usa uma tabela personalizada 'login', faremos a verificação manual ou via Attempt
        $user = Login::where('cadastro', function($query) use ($request) {
            $query->select('cpf_cnpj')
                  ->from('cadastro')
                  ->where('email', $request->email);
        })->first();

        if ($user && Hash::check($request->password, $user->senha)) {
            // Cria a sessão do usuário
            session(['user_id' => $user->id]);
            
            return response()->json([
                'success' => true,
                'redirect' => route('lobby')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'E-mail ou senha inválidos.'
        ], 401);
    }

    // Processar o logout (Equivalente ao seu logout.php)
    public function logout()
    {
        session()->forget('user_id');
        return redirect()->route('login');
    }
}
