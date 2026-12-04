<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UML: SeuilIrrigation (composition of Parcelle). */
    public function up(): void
    {
        Schema::create('seuils_irrigation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parcelle_id')->constrained('parcelles')->cascadeOnDelete();
            $table->enum('grandeur', ['HUMIDITE_SOL', 'TEMPERATURE', 'HUMIDITE_AIR', 'DEBIT', 'PLUVIOMETRE']);
            $table->decimal('valeur_min', 10, 2);
            $table->decimal('valeur_max', 10, 2);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            // At most one threshold per measured quantity and plot.
            $table->unique(['parcelle_id', 'grandeur']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seuils_irrigation');
    }
};
