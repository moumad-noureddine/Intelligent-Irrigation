<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UML: PrevisionMeteo (« concerne » 1 Parcelle). */
    public function up(): void
    {
        Schema::create('previsions_meteo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parcelle_id')->constrained('parcelles')->cascadeOnDelete();
            $table->dateTime('date');
            $table->decimal('temperature', 5, 2);
            $table->decimal('humidite_air', 5, 2);
            $table->decimal('probabilite_pluie', 5, 2)->comment('%');
            $table->decimal('precipitation_mm', 6, 2);
            $table->string('source', 30)->default('simulation');
            $table->timestamps();

            $table->unique(['parcelle_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('previsions_meteo');
    }
};
