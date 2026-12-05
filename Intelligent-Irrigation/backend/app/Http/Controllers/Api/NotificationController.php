<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** In-app notifications of the authenticated user. */
class NotificationController extends Controller
{
    /** GET /notifications?non_lues=1 — latest notifications + unread counter. */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->notifications();

        $notifications = (clone $query)
            ->with('alerte.parcelle')
            ->when($request->boolean('non_lues'), fn ($q) => $q->where('lue', false))
            ->latest()
            ->limit(min((int) $request->query('limit', 20), 100))
            ->get();

        return response()->json([
            'data' => NotificationResource::collection($notifications),
            'non_lues' => (clone $query)->where('lue', false)->count(),
        ]);
    }

    /** PATCH /notifications/{notification}/lue */
    public function marquerLue(Request $request, Notification $notification): NotificationResource
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
        $notification->update(['lue' => true]);

        return new NotificationResource($notification->load('alerte.parcelle'));
    }

    /** POST /notifications/tout-lire */
    public function toutLire(Request $request): JsonResponse
    {
        $n = $request->user()->notifications()->where('lue', false)->update(['lue' => true]);

        return response()->json(['message' => "{$n} notification(s) marquée(s) comme lue(s).", 'count' => $n]);
    }
}
