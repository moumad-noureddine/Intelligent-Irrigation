<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * UML: Programmation (« pilote » 1..* Electrovanne). Attached to a zone,
     * hence to its plot. `jours_semaine` stores ISO weekdays (1 = Monday).
     */
    public function up(): void
    {
        Schema::create('programmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->constrained('zones_irrigation')->cascadeOnDelete();
            $table->string('nom', 120);
            $table->enum('recurrence', ['unique', 'hebdomadaire'])->default('hebdomadaire');
            $table->json('jours_semaine')->nullable();
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->time('heure_debut');
            $table->unsignedSmallInteger('duree_minutes');
            $table->decimal('volume_cible_litres', 10, 2)->nullable();
            $table->boolean('actif')->default(true);
            $table->dateTime('derniere_execution')->nullable();
            $table->timestamps();

            $table->index(['zone_id', 'actif']);
        });

        Schema::create('electrovanne_programmation', function (Blueprint $table) {
            $table->foreignId('programmation_id')->constrained('programmations')->cascadeOnDelete();
            $table->foreignId('electrovanne_id')->constrained('electrovannes')->cascadeOnDelete();
            $table->primary(['programmation_id', 'electrovanne_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electrovanne_programmation');
        Schema::dropIfExists('programmations');
    }
};
