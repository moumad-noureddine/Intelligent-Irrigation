<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UML: Alerte — concerns one plot, optionally triggered by one measurement. */
    public function up(): void
    {
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parcelle_id')->constrained('parcelles')->cascadeOnDelete();
            $table->foreignId('mesure_id')->nullable()->constrained('mesures')->nullOnDelete();
            $table->enum('type', ['SEUIL_DEPASSE', 'CAPTEUR_HORS_LIGNE', 'VANNE_EN_DEFAUT', 'FUITE_DETECTEE', 'IRRIGATION_PROGRAMMEE', 'IRRIGATION_TERMINEE']);
            $table->enum('gravite', ['INFO', 'AVERTISSEMENT', 'CRITIQUE'])->default('AVERTISSEMENT');
            $table->string('message', 500);
            $table->boolean('acquittee')->default(false);
            $table->timestamps(); // created_at = UML dateCreation

            $table->index(['parcelle_id', 'acquittee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
