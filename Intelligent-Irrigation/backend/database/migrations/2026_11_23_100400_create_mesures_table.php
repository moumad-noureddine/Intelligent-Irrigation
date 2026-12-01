<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * UML: Mesure (composition of Capteur). `source` records honestly whether a
     * value comes from the software simulator or from a manual entry: no
     * physical IoT hardware is connected to this project.
     */
    public function up(): void
    {
        Schema::create('mesures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capteur_id')->constrained('capteurs')->cascadeOnDelete();
            $table->decimal('valeur', 10, 2);
            $table->dateTime('horodatage');
            $table->enum('source', ['simulation', 'manuelle'])->default('simulation');
            $table->timestamps();

            $table->index(['capteur_id', 'horodatage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesures');
    }
};
