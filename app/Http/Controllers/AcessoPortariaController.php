<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AcessoPortariaController extends Controller
{
    public function validarERedirecionar(Request $request)
    {
        $request->validate([
            'senha' => 'required|string',
            'evento_id' => 'required|exists:eventos,id',
        ]);

        // 1. Valida se a senha digitada confere com a do usuário logado
        if (! Hash::check($request->senha, auth()->user()->password)) {
            return back()->withErrors(['senha' => 'Senha incorreta!']);
        }

        // Busca o evento para passar os dados para a portaria
        $evento = Evento::findOrFail($request->evento_id);

        // 2. Gera um token/parâmetros seguros com tempo de expiração (ex: 1 minuto)
        $urlPortaria = env('URL_PROJETO_PORTARIA').'/sso-login';

        // Dados de acesso e do evento para sincronização
        $dadosAcesso = [
            'user_id' => auth()->user()->id,
            'email' => auth()->user()->email,
            'evento_id' => $evento->id,
            'evento_nome' => $evento->nome,
            'evento_capacidade' => $evento->capacidade,
            'evento_data' => $evento->data,
            'expires' => now()->addMinute()->timestamp,
        ];

        // Recuperar e decodificar a chave secreta compartilhada
        $rawKey = config('services.shared_secret');
        if (Str::startsWith($rawKey, 'base64:')) {
            $rawKey = base64_decode(substr($rawKey, 7));
        }

        // Instancia o criptografador nativo do Laravel com a chave compartilhada
        $encrypter = new Encrypter($rawKey, 'AES-256-CBC');
        $token = $encrypter->encrypt($dadosAcesso);

        // 3. Redireciona o usuário para o Projeto B passando o token
        return redirect()->away($urlPortaria.'?token='.urlencode($token));
    }
}
