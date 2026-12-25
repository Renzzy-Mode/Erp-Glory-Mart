<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['locations' => Location::all()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:locations,code'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $location = Location::create($validated);

        return response()->json(['location' => $location], 201);
    }

    public function update(Request $request, Location $location): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['sometimes', 'string', 'max:50', "unique:locations,code,{$location->id}"],
            'name' => ['sometimes', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $location->update($validated);

        return response()->json(['location' => $location]);
    }
}
