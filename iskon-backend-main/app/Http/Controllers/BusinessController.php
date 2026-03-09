<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\BusinessCategory;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    
    

    public function index()
    {
        $businesses = Business::with('category')
            ->orderBy('title', 'asc') // A to Z
            ->get();
		
        return view('admin.business_management.businesses.index', compact('businesses'));
    }

    public function create()
    {
        $categories = BusinessCategory::where('is_active', 1)->get();
        return view('admin.business_management.businesses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
             $userAuth = auth()->user();
            $request->validate([
                'title' => 'required|string|max:255',
                 'seo_title' => 'nullable',
				 'seo_description' => 'nullable',
                'link' => 'nullable|url',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:business_categories,id',
                'is_active' => 'required|boolean',
            ]);
             $slug = Str::slug($request->title);
             if (Business::where('slug', $slug)->exists()) {
            return back()->with('error', 'Slug already exists. Please use a different title.');
        }
           Business::create([
            'title' => $request->title,
            'slug' => $slug,
            'link' => $request->link,
		    'seo_title' => $request->seo_title,
			'seo_description' => $request->seo_description,	
            'description' => $request->description,
            'category_id' => $request->category_id,
            'is_active' => $request->is_active,
            'last_update' => $userAuth->name,
        ]);

            return redirect()->route('admin.businesses.index')->with('success', 'Business created.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit(Business $business)
    {
        $categories = BusinessCategory::where('is_active', 1)->get();
        return view('admin.business_management.businesses.edit', compact('business', 'categories'));
    }

    public function update(Request $request, Business $business)
    {
        try {
            $userAuth = auth()->user();
            $request->validate([
                'title' => 'required|string|max:255',
                'seo_title' => 'nullable',
				 'seo_description' => 'nullable',
                'link' => 'nullable|url',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:business_categories,id',
                'is_active' => 'required|boolean',
            ]);
            $slug = Str::slug($request->title);
            if (Business::where('slug', $slug)->where('id', '!=', $business->id)->exists()) {
            return back()->with('error', 'Slug already exists. Please use a different title.');
        }
             $business->update([
            'title' => $request->title,
            'slug' => $slug,
	   		'seo_title' => $request->seo_title,
			'seo_description' => $request->seo_description,		 
            'link' => $request->link,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'is_active' => $request->is_active,
            'last_update' => $userAuth->name,
        ]);


            return redirect()->route('admin.businesses.index')->with('success', 'Business updated.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

     public function destroy(Business $business)
    {
        $business->delete();
        return back()->with('success', 'Deleted successfully.');
    }
	
	//For API
	public function getBusinessData()
    {
        $businesses = Business::with('category')->where('is_active', 1)->get();
        return response()->json($businesses, 200);
    }
}
