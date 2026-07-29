<?php

namespace App\Http\Controllers;

use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RedirectController extends Controller
{
    public function redirectToProjectB(Request $request)
    {
        $user = auth()->user();

        // Payload com o identificador do usuário e timestamp de geração
        $payload = [
            'email' => $user->email,
            'created_at' => now()->timestamp,
        ];

        // Recuperar e decodificar a chave secreta compartilhada
        $rawKey = config('services.shared_secret');
        if (Str::startsWith($rawKey, 'base64:')) {
            $rawKey = base64_decode(substr($rawKey, 7));
        }

        // Instancia o criptografador nativo do Laravel com a chave compartilhada
        $encrypter = new Encrypter($rawKey, 'AES-256-CBC');
        $token = $encrypter->encrypt($payload);

        // Monta a URL de destino no Projeto B
        $url = 'https://projeto-b.com/auth/autologin?token='.urlencode($token);

        return redirect()->away($url);
    }
}
