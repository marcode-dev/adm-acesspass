<?php

namespace App\Http\Controllers;

use App\Models\Evento; // 1. Importe a Model do seu evento (ajuste o nome se for diferente)

class AdminController extends Controller
{
    public function dashboard()
    {
        // 2. Busca o evento no banco (pegando o primeiro ativo ou mais recente)
        $evento = Evento::first(); // Ou Evento::where('status', 'ativo')->first();

        // 3. Envia a variável $evento para a view usando compact()
        return view('dashboard-admin', compact('evento'));
    }
}
