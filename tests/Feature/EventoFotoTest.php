<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class EventoFotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_stores_event_images_in_the_public_images_folder(): void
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

        $this->actingAs($user);

        $file = UploadedFile::fake()->image('capa.jpg', 800, 600);

        $response = $this->post(route('eventos.storeMidia', $evento->id), [
            'foto' => $file,
        ]);

        $response->assertRedirect();

        $evento->refresh();

        $this->assertStringStartsWith('images/eventos/', $evento->foto);
        $this->assertFileExists(public_path($evento->foto));
    }
}
