<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Research;

class ResearchController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:research-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:research-create', ['only' => ['store','create']]);
        $this->middleware('permission:research-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:research-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $research = Research::all();
        $research = Research::orderBy('title', 'asc')
        ->get();
        return view('admin.research.index',compact('research'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.research.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $userAuth = auth()->user();
        $request->validate([
        'title' => 'required|string|max:255',
        'link' => 'nullable|string|max:255',
        'description' => 'nullable|string',
    ]);

    $research = new Research();
    $research->title = $request->title;
    $research->link = $request->link;
    $research->description = $request->description;
    $research->last_update = $userAuth->name;
    $research->save();

    return response()->json([
        'success' => true,
        'message' => 'Research saved successfully',
    ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $research = Research::findOrFail($id);
        return view('admin.research.edit',compact('research'));
    }   

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $userAuth = auth()->user();
        // dd($userAuth);
        $request->validate([
        'title' => 'required|string|max:255',
        'link' => 'nullable|string|max:255',
        'description' => 'nullable|string',
    ]);

    $research = Research::findOrFail($id);
    $research->title = $request->title;
    $research->link = $request->link;
    $research->status = $request->status;
    $research->description = $request->description;
    $research->last_update = $userAuth->name;
    $research->save();

    return response()->json([
        'success' => true,
        'message' => 'Research updated successfully',
    ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
{
    try {
        $research = Research::findOrFail($id);
        $research->delete();

        return redirect()->back()->with('success', 'Research deleted successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Something went wrong while deleting!');
    }
}

}
