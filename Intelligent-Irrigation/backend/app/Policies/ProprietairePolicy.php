<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Generic ownership policy shared by all agricultural resources
 * (registered for each model in AppServiceProvider).
 */
class ProprietairePolicy
{
    public function view(User $user, Model $model): bool
    {
        return $model->appartientA($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $model->appartientA($user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $model->appartientA($user);
    }
}
