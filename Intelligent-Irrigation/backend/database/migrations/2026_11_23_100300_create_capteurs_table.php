<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UML: Capteur (aggregated by Parcelle, here through its zone). */
    public function up(): void
    {
        Schema::create('capteurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->constrained('zones_irrigation')->cascadeOnDelete();
            $table->string('reference', 50)->unique();
            $table->enum('type', ['HUMIDITE_SOL', 'TEMPERATURE', 'HUMIDITE_AIR', 'DEBIT', 'PLUVIOMETRE']);
            $table->string('unite', 20);
            $table->enum('etat', ['ACTIF', 'HORS_LIGNE', 'EN_MAINTENANCE', 'EN_DEFAUT'])->default('ACTIF');
            $table->date('date_installation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capteurs');
    }
};
