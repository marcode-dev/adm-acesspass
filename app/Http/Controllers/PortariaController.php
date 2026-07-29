<?php

namespace App\Http\Controllers;

class PortariaController extends Controller
{
    // Adicione esta função dentro do seu controller:
    public function index()
    {
        return view('auth.login');
        // Nota: Garanta que você tem o arquivo de view em "resources/views/portaria/index.blade.php"
        // Ou, para testar rápido se funciona, você pode usar:
        // return "Portaria funcionando!";
    }
}
