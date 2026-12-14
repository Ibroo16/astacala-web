<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Sesi permainan yang dikirim dari aplikasi mobile. */
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();                     // kode sesi, contoh SES-7K2Q9A
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // akun yang membuat sesi
            $table->string('team_name', 100)->nullable();
            $table->json('players')->nullable();                      // [{name, role}]
            $table->string('status', 20)->default('berjalan')->index(); // berjalan | selesai | gagal
            $table->string('ending', 20)->nullable();                 // good | neutral | bad
            $table->unsignedTinyInteger('current_pos')->default(0);   // pos terakhir yang dicapai
            $table->unsignedTinyInteger('stamina')->default(10);      // sisa stamina tim
            $table->unsignedTinyInteger('clues_collected')->default(0); // 0-3 Story/Clue Card
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
