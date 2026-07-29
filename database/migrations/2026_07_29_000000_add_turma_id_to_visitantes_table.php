<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitantes', function (Blueprint $table) {
            if (! Schema::hasColumn('visitantes', 'turma_id')) {
                $table->foreignId('turma_id')->nullable()->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('visitantes', function (Blueprint $table) {
            if (Schema::hasColumn('visitantes', 'turma_id')) {
                $table->dropConstrainedForeignId('turma_id');
            }
        });
    }
};
