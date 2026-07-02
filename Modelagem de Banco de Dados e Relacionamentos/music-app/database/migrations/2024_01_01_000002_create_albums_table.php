<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * RESPOSTA À PERGUNTA DE REFLEXÃO:
 * A tabela 'albums' deve receber a Foreign Key (artist_id).
 * Motivo: No relacionamento 1:N, o lado "muitos" (N) sempre armazena a FK.
 * Um artista possui vários álbuns, portanto cada álbum pertence a um artista —
 * logo, a FK fica em 'albums', referenciando 'artists'.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('year')->nullable();
            $table->foreignId('artist_id')->constrained('artists')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
