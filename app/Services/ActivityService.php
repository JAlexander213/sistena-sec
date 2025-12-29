<?php

namespace App\Services;

use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityService
{
    public static function log($title, $action): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'title' => $title,
            'action' => $action,
            'read' => false,
        ]);
    }

    //Actividades del usuario
    public function byUser(int $userId, int $limit = 10) // por defecto 10 actividades
    {
        return Activity::where('user_id', $userId) // filtrar por user_id
            ->latest()
            ->take($limit) // limitar el número de resultados
            ->get();
    }
}
