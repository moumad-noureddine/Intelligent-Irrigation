<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Extension of the UML model: an irrigation zone (sector) belongs to exactly
     * one plot. Sensors, valves and schedules are attached to zones.
     */
    public function up(): void
    {
        Schema::create('zones_irrigation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parcelle_id')->constrained('parcelles')->cascadeOnDelete();
            $table->string('nom', 120);
            $table->decimal('superficie', 10, 2)->nullable()->comment('hectares');
            $table->enum('type_irrigation', ['goutte_a_goutte', 'aspersion', 'pivot', 'gravitaire'])->default('goutte_a_goutte');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zones_irrigation');
    }
};
