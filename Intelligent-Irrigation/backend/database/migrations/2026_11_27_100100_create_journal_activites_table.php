<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UML: JournalActivite (« trace » 0..1 Utilisateur). */
    public function up(): void
    {
        Schema::create('journal_activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 80);
            $table->enum('niveau', ['INFO', 'AVERTISSEMENT', 'CRITIQUE'])->default('INFO');
            $table->text('details')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps(); // created_at = UML horodatage

            $table->index(['niveau', 'created_at']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_activites');
    }
};
