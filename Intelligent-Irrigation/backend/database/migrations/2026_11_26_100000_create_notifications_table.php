<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * UML: Notification (composition of Alerte, « reçoit » 1 Utilisateur).
     * Only the in-app channel (PUSH) is delivered by this project.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alerte_id')->constrained('alertes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('canal', ['EMAIL', 'SMS', 'PUSH'])->default('PUSH');
            $table->dateTime('date_envoi')->nullable();
            $table->boolean('envoyee')->default(false);
            $table->boolean('lue')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'lue']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
