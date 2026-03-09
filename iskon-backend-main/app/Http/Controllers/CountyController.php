<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\County;
use Illuminate\Support\Str;

class CountyController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:cemeteries-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:cemeteries-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:cemeteries-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:cemeteries-delete', ['only' => ['destroy']]);
    }
    public function index()

    {
        $county = County::latest()->get();
        return view('admin.cemetery_management.county.index', compact('county'));
    }
	
	public function create()
    {
        return view('admin.cemetery_management.county.create');
    }
	
	 public function store(Request $request)
    {
        try {
            $userAuth = auth()->user();
            $request->validate([
                'name' => 'required|string|max:255',
               	 
            ]);
            
        
           County::create([
            'name' => $request->name,
             'last_update' => $userAuth->name,
			   
        ]);

            return redirect()->route('admin.county.index')->with('success', 'County created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
	
	 public function edit($id)
    {
		$county = County::findOrFail($id);
        return view('admin.cemetery_management.county.edit', compact('county'));
    }
	
	public function update(Request $request, County $county)
    {
        try {
            $userAuth = auth()->user();
            $request->validate([
                'name' => 'required|string|max:255',
				 
            ]);
          
            $county->update([
            'name' => $request->name,
            'last_update' => $userAuth->name,
           
        ]);
            return redirect()->route('admin.county.index')->with('success', 'county updated.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
	
	public function destroy(County $county)
    {
        $county->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
