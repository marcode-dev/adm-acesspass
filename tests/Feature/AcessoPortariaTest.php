<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcessoPortariaTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_redirects_to_portaria_with_a_secure_token(): void
    {
        config([
            'services.portaria.base_url' => 'http://portaria.test/portal',
            'services.shared_secret' => '0123456789abcdef0123456789abcdef',
        ]);

        $user = User::factory()->create([
            'password' => bcrypt('senha123'),
        ]);

        $evento = Evento::create([
            'user_id' => $user->id,
            'nome' => 'Evento teste',
            'categoria' => 'Palestra',
            'data' => '2026-08-01',
            'hora_inicio' => '08:00',
            'hora_termino' => '18:00',
            'local' => 'Auditório',
            'capacidade' => 100,
            'senha_evento' => bcrypt('Senha123!'),
        ]);

        $this->actingAs($user);

        $response = $this->post(route('portaria.validar-acesso'), [
            'senha' => 'senha123',
            'evento_id' => $evento->id,
        ]);

        $response->assertRedirect();
        $response->assertRedirectContains('http://portaria.test/portal/sso-login');
        $response->assertRedirectContains('token=');
    }
}
