<?php

namespace App\Models;

use App\Enums\CanalNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: Notification. */
class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = ['alerte_id', 'user_id', 'canal', 'date_envoi', 'envoyee', 'lue'];

    protected function casts(): array
    {
        return [
            'canal' => CanalNotification::class,
            'date_envoi' => 'datetime',
            'envoyee' => 'boolean',
            'lue' => 'boolean',
        ];
    }

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    public function destinataire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
