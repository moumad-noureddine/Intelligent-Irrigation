<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Remembers the occurrence for which the "upcoming irrigation" notice was sent. */
    public function up(): void
    {
        Schema::table('programmations', function (Blueprint $table) {
            $table->dateTime('dernier_rappel')->nullable()->after('derniere_execution');
        });
    }

    public function down(): void
    {
        Schema::table('programmations', function (Blueprint $table) {
            $table->dropColumn('dernier_rappel');
        });
    }
};
