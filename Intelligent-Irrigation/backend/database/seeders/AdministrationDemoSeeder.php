<?php

namespace Database\Seeders;

use App\Models\JournalActivite;
use App\Models\Parcelle;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Sample activity log entries and one report for the demonstration. */
class AdministrationDemoSeeder extends Seeder
{
    public function run(): void
    {
        $youssef = User::where('email', 'agriculteur@irrigation.test')->first();
        $fatima = User::where('email', 'fatima@irrigation.test')->first();

        $entrees = [
            [$youssef, 'auth.connexion', 'INFO', $youssef->email, '-6 days 07:42'],
            [$youssef, 'programmation.creation', 'INFO', 'Programmation « Goutte-à-goutte quotidien »', '-6 days 07:55'],
            [null, 'auth.echec_connexion', 'AVERTISSEMENT', 'inconnu@exemple.ma', '-4 days 22:13'],
            [$fatima, 'auth.connexion', 'INFO', $fatima->email, '-3 days 08:05'],
            [$youssef, 'irrigation.ouverture_manuelle', 'INFO', 'Électrovanne EV-002-1', '-3 days 14:10'],
            [$youssef, 'parcelle.modification', 'INFO', 'Parcelle « Parcelle Nord »', '-2 days 18:30'],
            [$youssef, 'auth.connexion', 'INFO', $youssef->email, '-1 day 06:58'],
        ];
        foreach ($entrees as [$user, $action, $niveau, $details, $quand]) {
            $e = JournalActivite::create(['user_id' => $user?->id, 'action' => $action, 'niveau' => $niveau, 'details' => $details, 'ip' => '192.168.1.'.mt_rand(10, 60)]);
            $e->forceFill(['created_at' => now()->modify($quand), 'updated_at' => now()->modify($quand)])->save();
        }

        $rapport = $youssef->rapports()->create([
            'periode_debut' => now()->subDays(30)->toDateString(),
            'periode_fin' => now()->subDay()->toDateString(),
            'format' => 'PDF',
        ]);
        $rapport->parcelles()->sync(Parcelle::where('user_id', $youssef->id)->where('statut', 'active')->pluck('id'));
    }
}
