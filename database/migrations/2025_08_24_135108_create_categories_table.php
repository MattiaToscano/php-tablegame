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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('min_age')->nullable(); // età minima consigliata
            $table->enum('complexity_level', ['Facile', 'Medio', 'Difficile'])->default('Medio');
            $table->enum('game_type', ['Strategia', 'Fortuna', 'Misto'])->default('Misto');
            $table->boolean('requires_cards')->default(false); // richiede carte
            $table->boolean('requires_dice')->default(false); // richiede dadi
            $table->boolean('requires_board')->default(false); // richiede tabellone
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
