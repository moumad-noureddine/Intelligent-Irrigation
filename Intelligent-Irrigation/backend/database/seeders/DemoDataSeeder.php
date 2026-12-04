<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\TypeCapteur;
use App\Models\Capteur;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\ZoneIrrigation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Realistic demonstration data for a farm of the Souss-Massa region.
 *
 * IMPORTANT: sensor readings inserted here are GENERATED values (source =
 * 'simulation'). They are not measurements from physical hardware.
 */
class DemoDataSeeder extends Seeder
{
    private const CODES = ['HUMIDITE_SOL' => 'HS', 'TEMPERATURE' => 'TP', 'HUMIDITE_AIR' => 'HA', 'DEBIT' => 'DB', 'PLUVIOMETRE' => 'PL'];

    public function run(): void
    {
        mt_srand(2026); // deterministic demo data

        User::create([
            'nom' => 'Système', 'prenom' => 'Administrateur', 'email' => 'admin@irrigation.test',
            'password' => 'password', 'role' => Role::Administrateur, 'niveau_acces' => 1,
        ]);

        $agriculteur = User::create([
            'nom' => 'Amrani', 'prenom' => 'Youssef', 'email' => 'agriculteur@irrigation.test',
            'password' => 'password', 'telephone' => '0661234567', 'role' => Role::Agriculteur,
            'nom_exploitation' => 'Domaine Argana Souss', 'adresse' => 'Douar Lamhadra, Biougra',
        ]);

        // A second farmer proves that data are isolated per owner.
        $voisine = User::create([
            'nom' => 'Idrissi', 'prenom' => 'Fatima Zahra', 'email' => 'fatima@irrigation.test',
            'password' => 'password', 'role' => Role::Agriculteur,
            'nom_exploitation' => 'Ferme Tifaouine', 'adresse' => 'Aït Amira',
        ]);

        foreach ($this->exploitation() as $p) {
            $this->creerParcelle($agriculteur, $p);
        }

        $this->creerParcelle($voisine, [
            'nom' => 'Serre Poivrons Aït Amira', 'localisation' => 'Aït Amira, Chtouka Aït Baha', 'superficie' => 1.8,
            'type_sol' => 'Sableux', 'latitude' => 30.1468, 'longitude' => -9.4891, 'statut' => 'active',
            'description' => 'Serre canarienne, poivrons sous abri.',
            'zones' => [
                ['nom' => 'Serre unique', 'superficie' => 1.8, 'type_irrigation' => 'goutte_a_goutte',
                    'capteurs' => ['HUMIDITE_SOL'], 'vannes' => [24],
                    'cultures' => [['nom' => 'Poivron', 'variete' => 'California Wonder', 'date_plantation' => '-70 days', 'date_recolte_prevue' => '+40 days', 'statut' => 'en_croissance', 'besoin_eau_journalier' => 5.5]]],
            ],
        ]);
    }

    /** Plots, zones, crops and equipment of the demo farm. */
    private function exploitation(): array
    {
        return [
            [
                'nom' => 'Serres Tomates Biougra', 'localisation' => 'Biougra, Chtouka Aït Baha', 'superficie' => 2.5,
                'type_sol' => 'Sablo-limoneux', 'latitude' => 30.2147, 'longitude' => -9.3731, 'statut' => 'active',
                'description' => 'Deux serres multichapelles en production de tomate grappe destinée à l’export.',
                'zones' => [
                    ['nom' => 'Serre A', 'superficie' => 1.2, 'type_irrigation' => 'goutte_a_goutte',
                        'capteurs' => ['HUMIDITE_SOL', 'TEMPERATURE', 'HUMIDITE_AIR'], 'vannes' => [30],
                        'cultures' => [['nom' => 'Tomate', 'variete' => 'Grappe — Ercole', 'date_plantation' => '-95 days', 'date_recolte_prevue' => '+60 days', 'statut' => 'en_croissance', 'besoin_eau_journalier' => 6.0]]],
                    ['nom' => 'Serre B', 'superficie' => 1.3, 'type_irrigation' => 'goutte_a_goutte',
                        'capteurs' => ['HUMIDITE_SOL', 'TEMPERATURE'], 'vannes' => [30],
                        'cultures' => [['nom' => 'Tomate cerise', 'variete' => 'Sakura', 'date_plantation' => '-60 days', 'date_recolte_prevue' => '+75 days', 'statut' => 'en_croissance', 'besoin_eau_journalier' => 5.2]]],
                ],
            ],
            [
                'nom' => 'Verger Agrumes Oulad Teima', 'localisation' => 'Oulad Teima, Taroudant', 'superficie' => 6.8,
                'type_sol' => 'Limono-argileux', 'latitude' => 30.3940, 'longitude' => -9.2090, 'statut' => 'active',
                'description' => 'Verger d’orangers Maroc Late et de clémentiniers Nour.',
                'zones' => [
                    ['nom' => 'Bloc Maroc Late', 'superficie' => 4.0, 'type_irrigation' => 'goutte_a_goutte',
                        'capteurs' => ['HUMIDITE_SOL', 'TEMPERATURE', 'DEBIT'], 'vannes' => [45, 45],
                        'cultures' => [['nom' => 'Oranger', 'variete' => 'Maroc Late', 'date_plantation' => '-2900 days', 'date_recolte_prevue' => '+120 days', 'statut' => 'en_croissance', 'besoin_eau_journalier' => 4.5]]],
                    ['nom' => 'Bloc Clémentiniers', 'superficie' => 2.8, 'type_irrigation' => 'goutte_a_goutte',
                        'capteurs' => ['HUMIDITE_SOL'], 'vannes' => [40],
                        'cultures' => [['nom' => 'Clémentinier', 'variete' => 'Nour', 'date_plantation' => '-2200 days', 'date_recolte_prevue' => '+30 days', 'statut' => 'en_croissance', 'besoin_eau_journalier' => 4.0]]],
                ],
            ],
            [
                'nom' => 'Champ Haricots Aït Melloul', 'localisation' => 'Aït Melloul, Inezgane', 'superficie' => 1.6,
                'type_sol' => 'Sableux', 'latitude' => 30.3390, 'longitude' => -9.4970, 'statut' => 'active',
                'description' => 'Haricot vert en plein champ, irrigation par aspersion.',
                'zones' => [
                    ['nom' => 'Secteur unique', 'superficie' => 1.6, 'type_irrigation' => 'aspersion',
                        'capteurs' => ['HUMIDITE_SOL', 'PLUVIOMETRE'], 'vannes' => [60],
                        'cultures' => [
                            ['nom' => 'Haricot vert', 'variete' => 'Contender', 'date_plantation' => '-35 days', 'date_recolte_prevue' => '+25 days', 'statut' => 'en_croissance', 'besoin_eau_journalier' => 5.0],
                            ['nom' => 'Haricot vert', 'variete' => 'Contender', 'date_plantation' => '-160 days', 'date_recolte_prevue' => '-90 days', 'statut' => 'recoltee', 'besoin_eau_journalier' => 5.0],
                        ]],
                ],
            ],
            [
                'nom' => 'Oliveraie Taroudant', 'localisation' => 'Freija, Taroudant', 'superficie' => 4.2,
                'type_sol' => 'Argilo-calcaire', 'latitude' => 30.4705, 'longitude' => -8.8770, 'statut' => 'active',
                'description' => 'Oliviers Picholine marocaine conduits en intensif.',
                'zones' => [
                    ['nom' => 'Rangs Est', 'superficie' => 2.1, 'type_irrigation' => 'goutte_a_goutte',
                        'capteurs' => ['HUMIDITE_SOL'], 'vannes' => [35],
                        'cultures' => [['nom' => 'Olivier', 'variete' => 'Picholine marocaine', 'date_plantation' => '-3650 days', 'date_recolte_prevue' => '+50 days', 'statut' => 'en_croissance', 'besoin_eau_journalier' => 3.0]]],
                    ['nom' => 'Rangs Ouest', 'superficie' => 2.1, 'type_irrigation' => 'goutte_a_goutte',
                        'capteurs' => ['HUMIDITE_SOL', 'TEMPERATURE'], 'vannes' => [35],
                        'cultures' => []],
                ],
            ],
            [
                'nom' => 'Parcelle Nord', 'localisation' => 'Biougra', 'superficie' => 1.2,
                'type_sol' => 'Limoneux', 'latitude' => 30.2290, 'longitude' => -9.3655, 'statut' => 'en_jachere',
                'description' => 'Parcelle au repos avant la prochaine campagne de melon.',
                'zones' => [],
            ],
        ];
    }

    private function creerParcelle(User $owner, array $data): Parcelle
    {
        $zones = $data['zones'];
        unset($data['zones']);
        $parcelle = $owner->parcelles()->create($data);

        foreach ($zones as $z) {
            $zone = $parcelle->zones()->create([
                'nom' => $z['nom'], 'superficie' => $z['superficie'], 'type_irrigation' => $z['type_irrigation'],
            ]);

            foreach ($z['cultures'] as $c) {
                $parcelle->cultures()->create([
                    ...$c,
                    'zone_id' => $zone->id,
                    'date_plantation' => Carbon::parse($c['date_plantation']),
                    'date_recolte_prevue' => Carbon::parse($c['date_recolte_prevue']),
                ]);
            }

            foreach ($z['capteurs'] as $type) {
                $capteur = $zone->capteurs()->create([
                    'reference' => sprintf('CAP-%03d-%s', $zone->id, self::CODES[$type]),
                    'type' => $type,
                    'unite' => TypeCapteur::from($type)->uniteParDefaut(),
                    'etat' => 'ACTIF',
                    'date_installation' => now()->subMonths(8)->toDateString(),
                ]);
                $this->historique($capteur);
            }

            foreach ($z['vannes'] as $i => $debit) {
                $zone->electrovannes()->create([
                    'reference' => sprintf('EV-%03d-%d', $zone->id, $i + 1),
                    'debit_nominal' => $debit,
                    'etat' => 'FERMEE',
                ]);
            }
        }

        return $parcelle;
    }

    /** Seven days of generated readings, one every three hours. */
    private function historique(Capteur $capteur): void
    {
        $rows = [];
        $humidite = 40 + mt_rand(0, 60) / 10;
        // One zone was not irrigated during the last two days: its readings drop below threshold.
        $sec = $capteur->zone->nom === 'Bloc Clémentiniers';
        $start = now()->subDays(7)->startOfHour();

        for ($t = $start->copy(); $t->lte(now()); $t->addHours(3)) {
            $h = (int) $t->format('G');
            $diurne = sin(($h - 9) / 24 * 2 * M_PI); // peak around 15:00

            $valeur = match ($capteur->type) {
                TypeCapteur::HumiditeSol => $humidite = ($h === 6 && $humidite < 45 && ! ($sec && $t->gt(now()->subDays(2))))
                    ? $humidite + 12 + mt_rand(0, 40) / 10        // morning irrigation refill
                    : max(15, $humidite - 0.9 - max(0, $diurne) * 1.2 - mt_rand(0, 5) / 10),
                TypeCapteur::Temperature => 19 + 8 * $diurne + mt_rand(-10, 10) / 10,
                TypeCapteur::HumiditeAir => 62 - 18 * $diurne + mt_rand(-30, 30) / 10,
                TypeCapteur::Debit => in_array($h, [6, 9], true) ? 40 + mt_rand(0, 60) / 10 : 0,
                TypeCapteur::Pluviometre => mt_rand(0, 100) > 95 ? mt_rand(5, 40) / 10 : 0,
            };

            $rows[] = [
                'capteur_id' => $capteur->id,
                'valeur' => round($valeur, 2),
                'horodatage' => $t->toDateTimeString(),
                'source' => 'simulation',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('mesures')->insert($rows);
    }
}
