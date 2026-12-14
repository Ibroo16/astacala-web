<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel kartu boardgame "Jejak di Atas Langit".
     * Jenis kartu: character, item, place, action.
     */
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // pembuat kartu
            $table->string('type', 20)->index();                  // character | item | place | action
            $table->string('name', 100);                          // nama kartu
            $table->unsignedTinyInteger('rarity')->nullable();    // bintang 1-5 (item & place)
            $table->text('description');                          // penjelasan / guide
            $table->string('ability', 100)->nullable();           // nama special ability (character)
            $table->text('effect')->nullable();                   // efek kartu / isi special ability
            $table->unsignedTinyInteger('stamina_cost')->nullable(); // biaya stamina (action)
            $table->string('image')->nullable();                  // path gambar di folder public
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
