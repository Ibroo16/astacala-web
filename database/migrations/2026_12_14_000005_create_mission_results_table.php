<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Hasil setiap misi dalam satu sesi permainan. */
    public function up(): void
    {
        Schema::create('mission_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mission_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20);                 // berhasil | gagal | dilewati
            $table->integer('score')->nullable();
            $table->integer('stamina_change')->default(0); // boleh negatif
            $table->boolean('clue_found')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_results');
    }
};
