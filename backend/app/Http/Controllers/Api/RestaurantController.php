<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RestaurantController extends Controller
{
    public function index()
    {
        return response()->json(Restaurant::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'album_number' => 'required',
        ]);

        $restaurant = Restaurant::create($validated);

        Cache::flush();

        return response()->json($restaurant, 201);
    }

    public function show($id)
    {
        return response()->json(Restaurant::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'album_number' => 'required',
        ]);

        $restaurant->update($validated);

        Cache::flush();

        return response()->json($restaurant);
    }

    public function destroy($id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $restaurant->delete();

        Cache::flush();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }

    public function nearby(Request $request)
    {
        $validated = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'required|numeric',
        ]);

        $cacheKey = "nearby:{$validated['lat']}:{$validated['lng']}:{$validated['radius']}";

        $restaurants = Cache::remember($cacheKey, 60, function () use ($validated) {

            return Restaurant::all()
                ->map(function ($restaurant) use ($validated) {

                    $distance = $this->haversineDistance(
                        $validated['lat'],
                        $validated['lng'],
                        $restaurant->latitude,
                        $restaurant->longitude
                    );

                    $restaurant->distance = round($distance, 2);

                    return $restaurant;
                })
                ->filter(function ($restaurant) use ($validated) {
                    return $restaurant->distance <= $validated['radius'];
                })
                ->sortBy('distance')
                ->values();
        });

        return response()->json($restaurants);
    }

    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a =
            sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) *
            sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
