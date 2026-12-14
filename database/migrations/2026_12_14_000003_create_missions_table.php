<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Misi di setiap pos pendakian. */
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('pos');                      // nomor pos (1, 2, 3, ...)
            $table->string('title', 100);                            // nama misi
            $table->string('category', 20)->index();                 // gunung | puzzle | misteri
            $table->string('ar_type', 30)->nullable();               // jenis interaksi AR
            $table->text('description');                             // cerita / penjelasan misi
            $table->text('objective')->nullable();                   // cara menyelesaikan misi
            $table->text('reward')->nullable();                      // hadiah / akibat
            $table->unsignedTinyInteger('stamina_cost')->nullable(); // biaya stamina
            $table->boolean('gives_clue')->default(false);           // memberi Story/Clue Card?
            $table->foreignId('card_id')->nullable()->constrained()->nullOnDelete(); // kartu terkait
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
