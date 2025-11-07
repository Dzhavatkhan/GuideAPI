<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Activity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    /**
     * Список всех организаций
     */
    public function index(): JsonResponse
    {
        $organizations = Organization::with(['building', 'activities'])->get();
        
        return response()->json([
            'data' => $organizations,
            'message' => 'Organizations retrieved successfully'
        ]);
    }

    /**
     * Информация об организации по ID
     */
    public function show($id): JsonResponse
    {
        $organization = Organization::with(['building', 'activities'])->findOrFail($id);
        
        return response()->json([
            'data' => $organization,
            'message' => 'Organization retrieved successfully'
        ]);
    }

    /**
     * Список организаций в здании
     */
    public function getByBuilding($buildingId): JsonResponse
    {
        $organizations = Organization::with(['building', 'activities'])
            ->where('building_id', $buildingId)
            ->get();

        return response()->json([
            'data' => $organizations,
            'message' => 'Organizations by building retrieved successfully'
        ]);
    }

    /**
     * Список организаций по виду деятельности
     */
    public function getByActivity($activityId): JsonResponse
    {
        $activity = Activity::findOrFail($activityId);
        
        // Получаем все дочерние активности (включая текущую)
        $allActivityIds = $activity->allDescendants()
            ->pluck('id')
            ->prepend($activity->id);

        $organizations = Organization::with(['building', 'activities'])
            ->whereHas('activities', function($query) use ($allActivityIds) {
                $query->whereIn('activities.id', $allActivityIds);
            })
            ->get();

        return response()->json([
            'data' => $organizations,
            'message' => 'Organizations by activity retrieved successfully'
        ]);
    }

    /**
     * Поиск организаций по названию
     */
    public function searchByName(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|min:2'
        ]);

        $organizations = Organization::with(['building', 'activities'])
            ->where('name', 'like', '%' . $request->name . '%')
            ->get();

        return response()->json([
            'data' => $organizations,
            'message' => 'Organizations search completed'
        ]);
    }

    /**
     * Организации в радиусе
     */
    public function getInRadius(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'required|numeric'
        ]);

        $lat = $request->lat;
        $lng = $request->lng;
        $radius = $request->radius;

        $organizations = Organization::with(['building', 'activities'])
            ->whereHas('building', function($query) use ($lat, $lng, $radius) {
                $query->whereRaw("
                    (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                    cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                    sin(radians(latitude)))) <= ?
                ", [$lat, $lng, $lat, $radius]);
            })
            ->get();

        return response()->json([
            'data' => $organizations,
            'message' => 'Organizations in radius retrieved successfully'
        ]);
    }

    /**
     * Организации в прямоугольной области
     */
    public function getInBounds(Request $request): JsonResponse
    {
        $request->validate([
            'north' => 'required|numeric',
            'south' => 'required|numeric',
            'east' => 'required|numeric',
            'west' => 'required|numeric'
        ]);

        $organizations = Organization::with(['building', 'activities'])
            ->whereHas('building', function($query) use ($request) {
                $query->whereBetween('latitude', [$request->south, $request->north])
                      ->whereBetween('longitude', [$request->west, $request->east]);
            })
            ->get();

        return response()->json([
            'data' => $organizations,
            'message' => 'Organizations in bounds retrieved successfully'
        ]);
    }
}