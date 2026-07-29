<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\Turma;
use App\Models\User;
use App\Models\Visitante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitanteAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_a_registered_person(): void
    {
        $user = User::factory()->create();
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

        $turma = Turma::create([
            'evento_id' => $evento->id,
            'nome' => 'TDS',
        ]);

        $visitante = Visitante::create([
            'evento_id' => $evento->id,
            'turma_id' => $turma->id,
            'nome' => 'Carlos',
            'cpf' => '12345678900',
            'telefone' => '11999999999',
        ]);

        $this->actingAs($user);

        $response = $this->post(route('eventos.admin.pessoas.update', [$evento->id, $visitante->id]), [
            'nome' => 'Carlos Novo',
            'turma_id' => $turma->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('visitantes', [
            'id' => $visitante->id,
            'nome' => 'Carlos Novo',
        ]);
    }

    public function test_admin_can_delete_a_registered_person(): void
    {
        $user = User::factory()->create();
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

        $turma = Turma::create([
            'evento_id' => $evento->id,
            'nome' => 'TDS',
        ]);

        $visitante = Visitante::create([
            'evento_id' => $evento->id,
            'turma_id' => $turma->id,
            'nome' => 'Ana',
            'cpf' => '12345678901',
            'telefone' => '11999999998',
        ]);

        $this->actingAs($user);

        $response = $this->post(route('eventos.admin.pessoas.destroy', [$evento->id, $visitante->id]));

        $response->assertRedirect();
        $this->assertDatabaseMissing('visitantes', ['id' => $visitante->id]);
    }
}
