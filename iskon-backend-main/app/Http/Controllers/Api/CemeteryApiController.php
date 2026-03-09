<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\County;
use App\Models\Cemetery;
use App\Models\Surname;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CemeteryApiController extends Controller
{
    public function counties()
    {
        return response()->json(County::select('id', 'name')->get());
    }

    public function index(Request $request)
    {
        $query = Cemetery::with('county');

        if ($request->has('county_id')) {
            $query->where('county_id', $request->county_id);
        }

        if ($request->has('cemetery_id')) {
            $query->where('id', $request->cemetery_id);
        }

        return response()->json(
        $query->select('id', 'name','short_description', 'county_id')
              ->orderBy('name', 'ASC') // 👈 Alphabetical order
              ->get()
    );
    }


    public function show($id)
    {
        $cemetery = Cemetery::with('county:id,name')->findOrFail($id);

        return response()->json([
            'id' => $cemetery->id,
            'name' => $cemetery->name,
            'short_description' => $cemetery->short_description,
            'description' => $cemetery->description,
            'county' => $cemetery->county->name ?? null,
        ]);
    }

    public function people($id)
    {
        $cemetery = Cemetery::findOrFail($id);

        return response()->json($cemetery->people_data ?? []);
    }
	
	public function personDetail_old($cemetery_id, $index)
	{
		$cemetery = Cemetery::findOrFail($cemetery_id);
		$people = $cemetery->people_data ?? [];

		if (!isset($people[$index])) {
			return response()->json(['message' => 'Person not found'], 404);
		}

		return response()->json($people[$index]);
	}


    public function personDetail($cemetery_id, $index)
{
    $cemetery = Cemetery::findOrFail($cemetery_id);
    $people = $cemetery->people_data ?? [];

    if (!isset($people[$index])) {
        return response()->json(['message' => 'Person not found'], 404);
    }

    $person = $people[$index];

    // Convert relative image paths to full URLs
    if (!empty($person['images']) && is_array($person['images'])) {
        foreach ($person['images'] as $key => $imgPath) {
            $person['images'][$key] = asset($imgPath); // or url('/') . '/' . $imgPath if not in storage
        }
    }

    // Add index as property (optional, if you're passing index manually)
    $person['index'] = $index;

    return response()->json($person);
}
	
	
	public function searchPeopleBySurname(Request $request) 
{
    $surname = $request->query('surname');
    

    if (!$surname) {
        return response()->json(['message' => 'Surname is required'], 400);
    }

    $matchingPeople = [];

    // Fetch all cemeteries (you can add pagination or filters if needed)
    $cemeteries = Cemetery::all();

    foreach ($cemeteries as $cemetery) {
        $people = $cemetery->people_data;

        if (is_array($people)) {
            foreach ($people as $person) {
                if (
                    isset($person['surname']) &&
                    Str::of($person['surname'])->lower()->contains(Str::lower($surname))
                ) {
                    // Optionally, add cemetery info with each person
                    $person['cemetery_id'] = $cemetery->id;
                    $person['cemetery_name'] = $cemetery->name;

                    $matchingPeople[] = $person;
                }
            }
        }
    }

    return response()->json($matchingPeople);
}
	
	public function surnameData()
    {
        return response()->json(Surname::all());
    }


    public function searchSurnameByCemetery(Request $request)
{
    $surname = $request->query('surname');
    $cemeteryId = $request->query('cemetery_id'); // ID of selected cemetery
    
    if (!$surname || !$cemeteryId) {
        return response()->json(['message' => 'Surname and cemetery_id are required'], 400);
    }

    // Find the specific cemetery
    $cemetery = Cemetery::find($cemeteryId);

    if (!$cemetery) {
        return response()->json(['message' => 'Cemetery not found'], 404);
    }

    $matchingPeople = [];

    $people = $cemetery->people_data;

    if (is_array($people)) {
        foreach ($people as $person) {
            if (
                isset($person['surname']) &&
                Str::of($person['surname'])->lower()->startsWith(Str::lower($surname))
            ) {
                // Add cemetery info if needed
                $person['cemetery_id'] = $cemetery->id;
                $person['cemetery_name'] = $cemetery->name;

                $matchingPeople[] = $person;
            }
        }
    }

    return response()->json($matchingPeople);
}


}
