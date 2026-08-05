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

        $usuario = auth()->user();

        if (! $usuario) {
            return back()->withErrors(['senha' => 'Você precisa estar autenticado para acessar a portaria.']);
        }

        if (! Hash::check($request->senha, $usuario->password)) {
            return back()->withErrors(['senha' => 'Senha incorreta!']);
        }

        $evento = Evento::findOrFail($request->evento_id);

        $baseUrlPortaria = config('services.portaria.base_url') ?? env('PORTARIA_BASE_URL');

        if (empty($baseUrlPortaria)) {
            $baseUrlPortaria = rtrim(config('app.url', 'http://localhost'), '/').'/LARAVEL/portaria-acesspass/public';
        } elseif (! Str::startsWith($baseUrlPortaria, ['http://', 'https://'])) {
            $baseUrlPortaria = rtrim(config('app.url', 'http://localhost'), '/').'/'.ltrim($baseUrlPortaria, '/');
        }

        $baseUrlPortaria = rtrim($baseUrlPortaria, '/');

        if (Str::endsWith($baseUrlPortaria, '/portaria')) {
            $baseUrlPortaria = substr($baseUrlPortaria, 0, -strlen('/portaria'));
        }

        $urlPortaria = $baseUrlPortaria.'/sso-login';

        $dadosAcesso = [
            'user_id' => $usuario->id,
            'email' => $usuario->email,
            'evento_id' => $evento->id,
            'evento_nome' => $evento->nome,
            'evento_capacidade' => $evento->capacidade,
            'evento_data' => $evento->data,
            'expires' => now()->addMinute()->timestamp,
        ];

        $rawKey = config('services.shared_secret');
        if (! $rawKey) {
            return back()->withErrors(['senha' => 'A chave compartilhada da integração não foi configurada.']);
        }

        if (Str::startsWith($rawKey, 'base64:')) {
            $rawKey = base64_decode(substr($rawKey, 7));
        }

        $encrypter = new Encrypter($rawKey, 'AES-256-CBC');
        $token = $encrypter->encrypt($dadosAcesso);

        return redirect()->away($urlPortaria.'?token='.urlencode($token));
    }
}
