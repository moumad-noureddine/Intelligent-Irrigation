<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Extension of the UML model: the attribute Parcelle.culture (String) is
     * promoted to an entity so that planting dates and status can be tracked.
     */
    public function up(): void
    {
        Schema::create('cultures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parcelle_id')->constrained('parcelles')->cascadeOnDelete();
            $table->foreignId('zone_id')->nullable()->constrained('zones_irrigation')->nullOnDelete();
            $table->string('nom', 120);
            $table->string('variete', 120)->nullable();
            $table->date('date_plantation');
            $table->date('date_recolte_prevue')->nullable();
            $table->enum('statut', ['planifiee', 'en_croissance', 'recoltee', 'abandonnee'])->default('en_croissance');
            $table->decimal('besoin_eau_journalier', 6, 2)->nullable()->comment('mm/jour');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cultures');
    }
};
