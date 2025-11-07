<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\JsonResponse;

class ActivityController extends Controller
{
    /**
     * Дерево деятельностей с ограничением вложенности
     */
    public function tree(): JsonResponse
    {
        $activities = Activity::with(['children.children'])
            ->whereNull('parent_id')
            ->where('level', 1)
            ->get();

        return response()->json([
            'data' => $activities,
            'message' => 'Activities tree retrieved successfully'
        ]);
    }
}