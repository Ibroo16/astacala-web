<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Story/Clue Card:
     *  - cards.clue_number      : urutan clue (1, 2, 3) untuk kartu berjenis "clue"
     *  - missions.clue_card_id  : Clue Card yang didapat pemain saat misi berhasil
     */
    public function up(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->unsignedTinyInteger('clue_number')->nullable()->after('stamina_cost');
        });

        Schema::table('missions', function (Blueprint $table) {
            $table->foreignId('clue_card_id')->nullable()->after('card_id')
                ->constrained('cards')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('clue_card_id');
        });

        Schema::table('cards', function (Blueprint $table) {
            $table->dropColumn('clue_number');
        });
    }
};
