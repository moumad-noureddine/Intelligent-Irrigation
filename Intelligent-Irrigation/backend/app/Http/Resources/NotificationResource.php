<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Notification */
class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'canal' => $this->canal->value,
            'lue' => $this->lue,
            'envoyee' => $this->envoyee,
            'date_envoi' => $this->date_envoi?->toIso8601String(),
            'alerte' => new AlerteResource($this->whenLoaded('alerte')),
        ];
    }
}
