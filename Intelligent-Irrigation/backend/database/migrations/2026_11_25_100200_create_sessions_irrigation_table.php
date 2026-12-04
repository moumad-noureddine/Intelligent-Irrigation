<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * UML: SessionIrrigation — an irrigation operation on one valve, optionally
     * triggered by a schedule. Software-managed: no pump is physically driven.
     */
    public function up(): void
    {
        Schema::create('sessions_irrigation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('electrovanne_id')->constrained('electrovannes')->cascadeOnDelete();
            $table->foreignId('programmation_id')->nullable()->constrained('programmations')->nullOnDelete();
            $table->dateTime('debut');
            $table->dateTime('fin')->nullable();
            $table->unsignedSmallInteger('duree_prevue_minutes')->nullable();
            $table->decimal('volume_eau_litres', 12, 2)->nullable();
            $table->enum('mode', ['MANUEL', 'PROGRAMME', 'AUTOMATIQUE']);
            $table->enum('statut', ['EN_COURS', 'TERMINEE', 'INTERROMPUE', 'ECHEC'])->default('EN_COURS');
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->index(['statut', 'debut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions_irrigation');
    }
};
