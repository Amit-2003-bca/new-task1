<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin\Page;
use Illuminate\Http\Request;
use App\Models\Admin\Navigation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NavigationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:header-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:header-create', ['only' => ['store']]);
        $this->middleware('permission:header-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:header-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $search_key = $request->search_key;
        $search_status = $request->search_status;
        $list = Navigation::orderBy('id', 'desc');
        if ($search_key) {
            $list = $list->where(function ($query) use ($search_key) {
                $query->where('title', 'like', '%' . $search_key . '%');
            });
        }
        $navigations = $list->paginate(10);
        if ($request->ajax()) {
            return view('admin.content_management.navigation.table', compact('navigations', 'search_key', 'search_status'));
        }

        return view('admin.content_management.navigation.index', compact('navigations'), ['page_title' => 'Menu List']);
    }

    public function create()
    {
        return view('admin.content_management.navigation.create');
    }

    public function store(Request $request)
    {
        // 🔹 Validate only required fields
        $validatedData = $request->validate([
            'title' => 'required',
            'storeObjectItems' => 'required',
            'storeObjectItems.*' => 'required', 
            'is_active' => 'required|boolean', 
        ], [
            'title.required' => 'The title field is required.',
            'storeObjectItems.required' => 'At least one item must be added.',
            'storeObjectItems.*.required' => 'Each item must have a value.',
            'is_active.required' => 'Please specify whether the menu is active or not.',
        ]);
    
        // 🔹 Store data if validation passes
        $navigation = new Navigation();
        $navigation->added_by = Auth::guard('admin')->user()->id;
        $navigation->title = $validatedData['title'];
        $navigation->background_color = $request->background_color ?? null;
        $navigation->text_link_color = $request->text_link_color ?? null;
        $navigation->hover_background_color = $request->hover_background_color ?? null;
        $navigation->link_hover_color = $request->link_hover_color ?? null;
        $navigation->parent_text_color = $request->parent_text_color ?? null;
        $navigation->parent_text_hover_color = $request->parent_text_hover_color ?? null;
        $navigation->items = json_encode($validatedData['storeObjectItems']); // Convert array to JSON
        $navigation->is_published = $validatedData['is_active'];
        $navigation->save();
    
        // 🔹 Redirect back with success message
        return redirect()->route('admin.navigations.index')->with('success', 'Menu Added Successfully!');
    }
    
    public function edit($id)
    {
        $navigation = Navigation::find($id);
        return view('admin.content_management.navigation.edit', compact('navigation'));
    }

    public function update(Request $request, $id)
    {
        //return $request->all();
        $navigation = Navigation::find($id);
        $navigation->title = $request->title;
        $navigation->background_color = $request->background_color;
        $navigation->text_link_color = $request->text_link_color;
        $navigation->hover_background_color = $request->hover_background_color;
        $navigation->link_hover_color = $request->link_hover_color;
        $navigation->parent_text_color = $request->parent_text_color;
        $navigation->parent_text_hover_color = $request->parent_text_hover_color;
        $navigation->items = $request->storeObjectItems;
        $navigation->is_published = $request->is_active;
        $navigation->last_update = auth()->user()->name;
        $navigation->save();

        return redirect()->route('admin.navigations.index')->with('success', 'Menu Added Successfully!');
    }

    public function destroy(Navigation $navigation)
    {
        $check = Page::where('navigation_id', $navigation->id)->first();
        if ($check) {
            return back()->with('error', 'Menu is set in pages!');
        } else {
            $navigation->delete();
            return back()->with('error', 'Menu Deleted Successfully!');
        }
    }

}
