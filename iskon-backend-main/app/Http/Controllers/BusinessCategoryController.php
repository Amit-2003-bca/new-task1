<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessCategory;
use Illuminate\Support\Str;

class BusinessCategoryController extends Controller
{
    public function index()

    {
        $categories = BusinessCategory::orderBy('name', 'asc') // A to Z
            ->get();
        return view('admin.business_management.business_category.index', compact('categories'));
    }

     public function create()
    {
        return view('admin.business_management.business_category.create');
    }

    public function store(Request $request)
    {
        try {
            $userAuth = auth()->user();
            $request->validate([
                'name' => 'required|string|max:255',
               	 'seo_title' => 'nullable',
				 'seo_description' => 'nullable',
                'is_active' => 'required|boolean',
            ]);
             $slug = Str::slug($request->name);
              // Check uniqueness of slug
        if (BusinessCategory::where('slug', $slug)->exists()) {
            return back()->with('error', 'Slug already exists. Please use a different name.');
        }
           BusinessCategory::create([
            'name' => $request->name,
			   'seo_title' => $request->seo_title,
			   'seo_description' => $request->seo_description,
            'slug' => $slug,
            'is_active' => $request->is_active,
            'last_update' => $userAuth->name,
        ]);

            return redirect()->route('admin.business-categories.index')->with('success', 'Category created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
		$category = BusinessCategory::findOrFail($id);
        return view('admin.business_management.business_category.edit', compact('category'));
    }

    public function update(Request $request, BusinessCategory $businessCategory)
    {
        try {
             $userAuth = auth()->user();
            $request->validate([
                'name' => 'required|string|max:255',
				 'seo_title' => 'nullable',
				 'seo_description' => 'nullable',
                'is_active' => 'required|boolean',
            ]);
            $slug = Str::slug($request->name);
            if (BusinessCategory::where('slug', $slug)->where('id', '!=', $businessCategory->id)->exists()) {
            return back()->with('error', 'Slug already exists. Please use a different name.');
        }
            $businessCategory->update([
            'name' => $request->name,
            'slug' => $slug,
				'seo_title' => $request->seo_title,
			   'seo_description' => $request->seo_description,
            'is_active' => $request->is_active,
            'last_update' => $userAuth->name,
        ]);
            return redirect()->route('admin.business-categories.index')->with('success', 'Category updated.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(BusinessCategory $businessCategory)
    {
        $businessCategory->delete();
        return back()->with('success', 'Deleted successfully.');
    }
	
	//For API
	public function getCategoryData()
    {
        return response()->json(BusinessCategory::all(), 200);
    }

}
