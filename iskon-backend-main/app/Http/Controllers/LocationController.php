<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class LocationController extends Controller
{
   public function getStates()
{
    ini_set('memory_limit', '512M');

    $path = public_path('data/states_cities.json');
    $json = file_get_contents($path);

    $states = json_decode($json, true);

    $stateList = collect($states)
        ->where('country_id', 101) // only India states
        ->map(function ($state) {
            return [
                'id' => $state['id'],
                'name' => $state['name']
            ];
        })
        ->values();

    return response()->json($stateList);
}


    public function getCities($state_id)
{
    ini_set('memory_limit', '1024M');

    $path = public_path('data/states_cities.json');
    $json = file_get_contents($path);

    $states = json_decode($json, true);

    // state find karo
    $state = collect($states)->firstWhere('id', (int)$state_id);

    if (!$state) {
        return response()->json([
            'status' => false,
            'message' => 'State not found'
        ]);
    }


    $cities = $state['cities'] ?? [];

     $cityList = collect($cities)->map(function ($city) {
        return [
            'id' => $city['id'] ?? null,
            'name' => $city['name'] ?? null
        ];
    });

    return response()->json([
        'status' => true,
        'data' => $cityList
    ]);
}
}
