<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UML: Electrovanne. `etat` is a software state, no hardware is driven. */
    public function up(): void
    {
        Schema::create('electrovannes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->constrained('zones_irrigation')->cascadeOnDelete();
            $table->string('reference', 50)->unique();
            $table->decimal('debit_nominal', 8, 2)->comment('litres par minute');
            $table->enum('etat', ['OUVERTE', 'FERMEE', 'EN_DEFAUT'])->default('FERMEE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electrovannes');
    }
};
