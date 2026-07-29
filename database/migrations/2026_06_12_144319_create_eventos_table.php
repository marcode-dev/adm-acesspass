<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Garante que a tabela antiga seja derrubada antes de criar a nova corrigida
        Schema::dropIfExists('eventos');

        Schema::create('eventos', function (Blueprint $table) {
            $table->id();

            // Vincula o evento ao usuário dono da conta
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Informações do evento (Alinhadas com o Formulário)
            $table->string('nome');
            $table->string('categoria');
            $table->text('descricao')->nullable();
            $table->string('local')->nullable();

            // 🌟 Senha de segurança forte para acesso inter-sistemas
            $table->string('senha_evento');

            // Data e horários separados
            $table->date('data')->nullable();
            $table->string('hora_inicio')->nullable();
            $table->string('hora_termino')->nullable();

            // Status do evento automático
            $table->enum('status', [
                'ativo',
                'agendado',
                'finalizado',
            ])->default('agendado');

            // Controle de participantes
            $table->integer('capacidade')->default(0);
            $table->integer('presentes')->default(0);

            // Imagem do evento
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
