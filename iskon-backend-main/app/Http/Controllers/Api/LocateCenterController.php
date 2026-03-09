<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LocateCenter;
use App\Models\Facility;

class LocateCenterController extends Controller
{
    public function getApiData(Request $request)
{
    try {

        $centers = LocateCenter::where('status',1)
            ->select('id','name','address','map_path','phone','time_from','time_to','state','city','image','facilities')
            ->latest()
            ->get();

        // 🔥 Sab facility ids collect karo
        $allFacilityIds = $centers
            ->pluck('facilities')
            ->flatten()
            ->unique()
            ->filter();

        // 🔥 Ek hi query me facility names nikaalo
        $facilities = Facility::whereIn('id', $allFacilityIds)
            ->pluck('name','id');

        // 🔥 Map karke name attach karo
        $centers->map(function ($center) use ($facilities) {

           $center->facility_names = collect($center->facilities)
        ->map(fn($id) => $facilities[$id] ?? null)
        ->filter()
        ->values();

            return $center;
        });

        return response()->json([
            'status' => true,
            'data'   => $centers
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message'=> 'Something went wrong'
        ], 500);
    }
}


public function filterCenters(Request $request)
{
    try {

        $query = LocateCenter::where('status', 1)
            ->select('id','name','address','map_path','phone','time_from','time_to','state','city','image','facilities');

        // 🔥 State filter
        if ($request->state) {
            $query->where('state', $request->state);
        }

        // 🔥 City filter
        if ($request->city) {
            $query->where('city', $request->city);
        }

        $centers = $query->latest()->get();

        // 🔥 Sab facility ids collect karo
        $allFacilityIds = $centers
            ->pluck('facilities')
            ->flatten()
            ->unique()
            ->filter();

        // 🔥 Facility names nikaalo
        $facilities = Facility::whereIn('id', $allFacilityIds)
            ->pluck('name','id');

        // 🔥 Map facility names
        $centers->map(function ($center) use ($facilities) {

            $center->facility_names = collect($center->facilities)
                ->map(fn($id) => $facilities[$id] ?? null)
                ->filter()
                ->values();

            return $center;
        });

        return response()->json([
            'status' => true,
            'data'   => $centers
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message'=> 'Something went wrong'
        ], 500);
    }
}

}
