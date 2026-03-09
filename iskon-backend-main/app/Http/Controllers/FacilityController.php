<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::latest()->paginate(10);
        return view('admin.facility.index', compact('facilities'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|array',
            'name.*' => 'required|distinct|unique:facilities,name'
        ]);

        foreach($request->name as $name){
            Facility::create([
            'name' => $name,
            'status' => 1
        ]);
    }

        return response()->json([
            'status' => true,
            'message' => 'Facility Added Successfully'
        ]);
    }

    public function edit($id)
    {
        $facility = Facility::findOrFail($id);
        return response()->json($facility);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:facilities,name,' . $id
        ]);

        $facility = Facility::findOrFail($id);
        $facility->update([
            'name' => $request->name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Facility Updated Successfully'
        ]);
    }

    public function destroy($id)
    {
        Facility::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Facility Deleted Successfully'
        ]);
    }
}
