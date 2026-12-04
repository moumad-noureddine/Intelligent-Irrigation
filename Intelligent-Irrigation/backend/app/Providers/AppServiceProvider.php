<?php

namespace App\Providers;

use App\Models\Alerte;
use App\Models\Capteur;
use App\Models\Culture;
use App\Models\Electrovanne;
use App\Models\Parcelle;
use App\Models\Programmation;
use App\Models\SeuilIrrigation;
use App\Models\SessionIrrigation;
use App\Models\ZoneIrrigation;
use App\Policies\ProprietairePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach ([Parcelle::class, ZoneIrrigation::class, Culture::class, Capteur::class, Electrovanne::class,
            SeuilIrrigation::class, Programmation::class, SessionIrrigation::class, Alerte::class] as $model) {
            Gate::policy($model, ProprietairePolicy::class);
        }
    }
}
