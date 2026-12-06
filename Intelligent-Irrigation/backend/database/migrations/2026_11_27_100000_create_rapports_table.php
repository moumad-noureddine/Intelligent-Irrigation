<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UML: Rapport (« génère » Agriculteur 1 — 0..*, « couvre » 1..* Parcelle). */
    public function up(): void
    {
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('periode_debut');
            $table->date('periode_fin');
            $table->enum('format', ['PDF', 'CSV']);
            $table->timestamps(); // created_at = UML dateGeneration
        });

        Schema::create('parcelle_rapport', function (Blueprint $table) {
            $table->foreignId('rapport_id')->constrained('rapports')->cascadeOnDelete();
            $table->foreignId('parcelle_id')->constrained('parcelles')->cascadeOnDelete();
            $table->primary(['rapport_id', 'parcelle_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcelle_rapport');
        Schema::dropIfExists('rapports');
    }
};
