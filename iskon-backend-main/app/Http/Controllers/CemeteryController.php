<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cemetery;
use App\Models\County;

class CemeteryController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:cemeteries-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:cemeteries-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:cemeteries-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:cemeteries-delete', ['only' => ['destroy']]);
    }
	
	public function index_old()
	{
		$cemeteries = Cemetery::with('county')->latest()->get();
		return view('admin.cemetery_management.cemeteries.index', compact('cemeteries'));
	}

    public function index(Request $request)
    {
        $query = Cemetery::with('county')->latest();

        // Filter by selected county_id
        if ($request->filled('county_id')) {
            $query->where('county_id', $request->county_id);
        }
         // Filter by cemetery name search
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    } 
         $perPage = $request->get('per_page', 10);
        $cemeteries = $query->paginate($perPage)
                        ->appends($request->query());
        $counties = County::orderBy('name')->get(); // For dropdown
        
        return view('admin.cemetery_management.cemeteries.index', compact('cemeteries', 'counties'));
    }
	
    public function create()
    {
        $counties = County::all();
        return view('admin.cemetery_management.cemeteries.create', compact('counties'));
    }
	
	public function store(Request $request)
{
    $userAuth = auth()->user();
    $validated = $request->validate([
        'county_id' => 'nullable|exists:counties,id',
        'name' => 'required|string|max:255',
        'short_description' => 'nullable|string',
        'description' => 'nullable|string',
        'people_data' => 'nullable|array',
        'people_data.*.surname' => 'nullable|string',
        'people_data.*.name' => 'nullable|string',
        'people_data.*.age' => 'nullable|string',
        'people_data.*.birth_year' => 'nullable|string',
        'people_data.*.death_year' => 'nullable|string',
        'people_data.*.burial_year' => 'nullable|string',
        'csv_file' => 'nullable|file|mimes:csv,txt',
    ]);

    $peopleFromForm = $validated['people_data'] ?? [];

   

    // ✅ Parse CSV file if uploaded
    if ($request->hasFile('csv_file')) {
        $file = $request->file('csv_file');
        //$csv = array_map('str_getcsv', file($file));
        $csvData = array_map('str_getcsv', file($file));
        // Remove header row if needed (optional):
       // $headers = array_map('strtolower', $csv[0]);
		$headers = array_shift($csvData);
      //  unset($csv[0]);

         foreach ($csvData as $index => $row) {
            $peopleData[] = [
                'surname' => $row[0] ?? '',
                'name' => $row[1] ?? '',
                'age' => $row[2] ?? null,
                'birth_year' => $row[3] ?? null,
				'birth_month' => $row[4] ?? null,
				'birth_day' => $row[5] ?? null,
                'death_year' => $row[6] ?? null,
				'death_month' => $row[7] ?? null,
				'death_day' => $row[8] ?? null,
				'notes' => $row[9] ?? null,
                'burial_year' => $row[10] ?? null,
				'plot' => $row[11] ?? null,
                'images' => $row[12] ?? null,
                'index' => $index,
            ];
        }

        if (!empty($peopleData)) {
            $peopleFromForm = $peopleData;
        }
    }

    // ✅ Add index to each person
   // foreach ($peopleFromForm as $i => &$person) {
     //   $person['index'] = $i;
   // }
// dd($peopleFromForm);
   // Handle image uploads for the form data
    foreach ($peopleFromForm as $i => &$person) {
        $images = [];

        // If new images are uploaded, save them
        if ($request->hasFile("people_data.$i.images")) {
            foreach ($request->file("people_data.$i.images") as $imageFile) {
                if ($imageFile->isValid()) {
                    $filename = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                    $imageFile->move(public_path('cemetery_people_images'), $filename);
                    $images[] = 'cemetery_people_images/' . $filename;
                }
            }
        }

        // Add the images to the person data
        $person['images'] = $images;
    }

    $validated['people_data'] = $peopleFromForm ?? [];
    $validated['last_update'] = $userAuth->name;
    Cemetery::create($validated);

    return redirect()->route('admin.cemeteries.index')->with('success', 'Cemetery created successfully!');
}

    public function store2(Request $request)
    {
        $validated = $request->validate([
            'county_id' => 'nullable|exists:counties,id',
            'name' => 'required|string|max:255',
			'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'people_data' => 'nullable|array',
            'people_data.*.surname' => 'nullable|string',
            'people_data.*.name' => 'nullable|string',
            'people_data.*.age' => 'nullable|string',
            'people_data.*.birth_year' => 'nullable|string',
            'people_data.*.death_year' => 'nullable|string',
            'people_data.*.burial_year' => 'nullable|string',
			'csv_file' => 'nullable|file|mimes:csv,txt',
        ]);
		
		if (!empty($validated['people_data'])) {
        foreach ($validated['people_data'] as $i => &$person) {
            $person['index'] = $i;
        }
    }

        Cemetery::create($validated);

        return redirect()->back()->with('success', 'Cemetery created successfully!');
    }
	
	public function edit($id)
	{
		$cemetery = Cemetery::findOrFail($id);
        // dd($cemetery);
		$counties = County::all();
        $people = $cemetery->people_data;

    if (!empty($people) && is_array($people)) {
        usort($people, function ($a, $b) {
            return strcmp(strtolower($a['surname']), strtolower($b['surname']));
        });
    }

		return view('admin.cemetery_management.cemeteries.edit', compact('cemetery', 'counties','people'));
	}

    public function update(Request $request, $id)
{
    $userAuth = auth()->user();
    $validated = $request->validate([
        'county_id' => 'required|exists:counties,id',
        'name' => 'required|string|max:255',
        'short_description' => 'nullable|string',
        'description' => 'nullable|string',
        'people_data' => 'nullable|array',
        'csv_file' => 'nullable|file|mimes:csv,txt',
    ]);

    $cemetery = Cemetery::findOrFail($id);

    $updatedPeople = [];

    // 👉 If CSV is uploaded, override everything
    if ($request->hasFile('csv_file')) {
        $file = $request->file('csv_file');
        $csvData = array_map('str_getcsv', file($file));

        $headers = array_shift($csvData); // remove header

        foreach ($csvData as $index => $row) {
            $updatedPeople[] = [
                'surname' => $row[0] ?? '',
                'name' => $row[1] ?? '',
                'age' => $row[2] ?? null,
                'birth_year' => $row[3] ?? null,
                'birth_month' => $row[4] ?? null,
                'birth_day' => $row[5] ?? null,
                'death_year' => $row[6] ?? null,
                'death_month' => $row[7] ?? null,
                'death_day' => $row[8] ?? null,
                'notes' => $row[9] ?? null,
                'burial_year' => $row[10] ?? null,
                'plot' => $row[11] ?? null,
                'images' => $row[12] ?? null,
                'index' => $index,
            ];
        }
    }

    // 👉 Form update
    elseif ($request->has('people_data')) {
        foreach ($request->people_data as $i => $person) {

            // Preserve only those images which are still in hidden input
            $images = $person['existing_images'] ?? [];

            // If new images uploaded
            if ($request->hasFile("people_data.$i.images")) {
                foreach ($request->file("people_data.$i.images") as $imageFile) {
                    if ($imageFile->isValid()) {
                        $filename = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                        $imageFile->move(public_path('cemetery_people_images'), $filename);
                        $images[] = 'cemetery_people_images/' . $filename;
                    }
                }
            }

            // Push updated record (ONLY those coming from request)
            $updatedPeople[] = [
                'surname' => $person['surname'] ?? '',
                'name' => $person['name'] ?? '',
                'age' => $person['age'] ?? null,
                'birth_year' => $person['birth_year'] ?? null,
                'birth_month' => $person['birth_month'] ?? null,
                'birth_day' => $person['birth_day'] ?? null,
                'death_year' => $person['death_year'] ?? null,
                'death_month' => $person['death_month'] ?? null,
                'death_day' => $person['death_day'] ?? null,
                'notes' => $person['notes'] ?? null,
                'burial_year' => $person['burial_year'] ?? null,
                'plot' => $person['plot'] ?? null,
                'images' => $images,
                'index' => $i,
            ];
        }
    }
    // 👉 Update database (only the new updatedPeople array)
    $cemetery->update([
        'county_id' => $request->county_id,
        'name' => $request->name,
        'short_description' => $request->short_description,
        'description' => $request->description,
        'last_update' => $userAuth->name,
        'people_data' => $updatedPeople,
    ]);

    return redirect()->back()->with('success', 'Cemetery updated successfully.');
}

    
    public function update33(Request $request, $id)
{
    // dd($request->people_data);
    $validated = $request->validate([
        'county_id' => 'required|exists:counties,id',
        'name' => 'required|string|max:255',
        'short_description' => 'nullable|string',
        'description' => 'nullable|string',
        'people_data' => 'nullable|array',
        'csv_file' => 'nullable|file|mimes:csv,txt',
    ]);

    $cemetery = Cemetery::findOrFail($id);
    
    $existingPeople = $cemetery->people_data ?? [];
    $updatedPeople = $existingPeople;

    // 👉 If CSV is uploaded, override everything
    if ($request->hasFile('csv_file')) {
        $file = $request->file('csv_file');
        $csvData = array_map('str_getcsv', file($file));

        $headers = array_shift($csvData); // remove header

        $updatedPeople = []; // override all existing
        foreach ($csvData as $index => $row) {
            $updatedPeople[] = [
                'surname' => $row[0] ?? '',
                'name' => $row[1] ?? '',
                'age' => $row[2] ?? null,
                'birth_year' => $row[3] ?? null,
                'birth_month' => $row[4] ?? null,
                'birth_day' => $row[5] ?? null,
                'death_year' => $row[6] ?? null,
                'death_month' => $row[7] ?? null,
                'death_day' => $row[8] ?? null,
                'notes' => $row[9] ?? null,
                'burial_year' => $row[10] ?? null,
                'plot' => $row[11] ?? null,
                'images' => $row[12] ?? null,
                'index' => $index,
            ];
        }
    }

    // 👉 Form update
    elseif ($request->has('people_data')) {
        foreach ($request->people_data as $i => $person) {
           
            $images = $existingPeople[$i]['images'] ?? [];

            if ($request->hasFile("people_data.$i.images")) {
                
                foreach ($request->file("people_data.$i.images") as $imageFile) {
                    if ($imageFile->isValid()) {
                        $filename = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                        $imageFile->move(public_path('cemetery_people_images'), $filename);
                        $images[] = 'cemetery_people_images/' . $filename;
                    }
                }
            }
//  dd($person['surname']);
            // Update or Add
            $updatedPeople[] = [
                'surname' => $person['surname'] ?? '',
                'name' => $person['name'] ?? '',
                'age' => $person['age'] ?? null,
                'birth_year' => $person['birth_year'] ?? null,
                'birth_month' => $person['birth_month'] ?? null,
                'birth_day' => $person['birth_day'] ?? null,
                'death_year' => $person['death_year'] ?? null,
                'death_month' => $person['death_month'] ?? null,
                'death_day' => $person['death_day'] ?? null,
                'notes' => $person['notes'] ?? null,
                'burial_year' => $person['burial_year'] ?? null,
                'plot' => $person['plot'] ?? null,
                'images' => $images,
                'index' => $i,
            ];
        }
    }

    // 👉 Update database
    $cemetery->update([
        'county_id' => $request->county_id,
        'name' => $request->name,
        'short_description' => $request->short_description,
        'description' => $request->description,
        'people_data' => $updatedPeople ,
    ]);

    return redirect()->back()->with('success', 'Cemetery updated successfully.');
}

	public function update_old(Request $request, $id)
	{
         
		$validated = $request->validate([
			'county_id' => 'required|exists:counties,id',
			'name' => 'required|string|max:255',
			'short_description' => 'nullable|string',
			'description' => 'nullable|string',
			'people_data' => 'nullable|array',
			'csv_file' => 'nullable|file|mimes:csv,txt',
		]);
		
		$cemetery = Cemetery::findOrFail($id);
        
		 $peopleData = [];
		
		
		 if ($request->hasFile('csv_file')) {
        $file = $request->file('csv_file');
        $csvData = array_map('str_getcsv', file($file));

        // Remove header row
        $headers = array_shift($csvData);

        foreach ($csvData as $index => $row) {
            $peopleData[] = [
                'surname' => $row[0] ?? '',
                'name' => $row[1] ?? '',
                'age' => $row[2] ?? null,
                'birth_year' => $row[3] ?? null,
				'birth_month' => $row[4] ?? null,
				'birth_day' => $row[5] ?? null,
                'death_year' => $row[6] ?? null,
				'death_month' => $row[7] ?? null,
				'death_day' => $row[8] ?? null,
				'notes' => $row[9] ?? null,
                'burial_year' => $row[10] ?? null,
				'plot' => $row[11] ?? null,
                'index' => $index,
            ];
        }
    } 
     elseif ($request->has('people_data')) {
       
        foreach ($request->people_data as $i => $person) {
             $images = $person['existing_images'] ?? [];
                
            if ($request->hasFile("people_data.$i.images")) {
                foreach ($request->file("people_data.$i.images") as $imageFile) {
                    if ($imageFile->isValid()) {
                        $filename = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                        $imageFile->move(public_path('cemetery_people_images'), $filename);
                        $images[] = 'cemetery_people_images/' . $filename;
                    }
                    
                }
            }
            if (empty($images) && isset($person['existing_images'])) {
                        $images = $person['existing_images'];
                    }
            $peopleData[] = [
                'surname' => $person['surname'] ?? '',
                'name' => $person['name'] ?? '',
                'age' => $person['age'] ?? null,
                'birth_year' => $person['birth_year'] ?? null,
                'birth_month' => $person['birth_month'] ?? null,
                'birth_day' => $person['birth_day'] ?? null,
                'death_year' => $person['death_year'] ?? null,
                'death_month' => $person['death_month'] ?? null,
                'death_day' => $person['death_day'] ?? null,
                'notes' => $person['notes'] ?? null,
                'burial_year' => $person['burial_year'] ?? null,
                'plot' => $person['plot'] ?? null,
                'images' => !empty($images) ? $images : ($person['images'] ?? []),
                'index' => $i,
            ];
        }
    }
    else {
        // Agar CSV nahi diya to normal form se lo (optional)
        $peopleData = $request->people_data ?? [];
    }

		
		
		$cemetery->update([
        'county_id' => $request->county_id,
        'name' => $request->name,
        'short_description' => $request->short_description,
        'description' => $request->description,
        'people_data' => $peopleData,
    ]);

		return redirect()->route('admin.cemeteries.index')->with('success', 'Cemetery updated successfully.');
	}
	
	public function destroy(Cemetery $cemetery)
	{
		try {
			$cemetery->delete();
			return redirect()->route('admin.cemeteries.index')->with('success', 'Cemetery deleted successfully.');
		} catch (\Exception $e) {
			return redirect()->back()->with('error', 'Failed to delete cemetery.');
		}
	}
}
