<?php

namespace App\Providers;

use App\Contracts\IServiceMeteo;
use App\Contracts\IServiceNotification;
use App\Services\Meteo\ServiceMeteoOpenMeteo;
use App\Services\Meteo\ServiceMeteoSimule;
use App\Services\Notification\ServiceNotificationApplication;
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
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // UML interfaces bound to their implementations.
        $this->app->bind(IServiceMeteo::class, fn () => config('irrigation.meteo.driver') === 'open-meteo'
            ? new ServiceMeteoOpenMeteo
            : new ServiceMeteoSimule);
        $this->app->bind(IServiceNotification::class, ServiceNotificationApplication::class);
    }

    public function boot(): void
    {
        foreach ([Parcelle::class, ZoneIrrigation::class, Culture::class, Capteur::class, Electrovanne::class,
            SeuilIrrigation::class, Programmation::class, SessionIrrigation::class, Alerte::class] as $model) {
            Gate::policy($model, ProprietairePolicy::class);
        }

        // The password-reset e-mail points to the React page, not to a Blade view.
        ResetPassword::createUrlUsing(function ($user, string $token) {
            return config('irrigation.frontend_url').'/reinitialiser-mot-de-passe?token='.$token.'&email='.urlencode($user->email);
        });
    }
}
