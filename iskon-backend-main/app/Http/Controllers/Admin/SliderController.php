<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $sliders = Slider::latest()->get();
        return view('admin.slider.index',compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.slider.create');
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
        $validator = \Validator::make($request->all(), [
        'title' => 'nullable|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        'order' => 'nullable|integer',
        'link' => 'nullable|string|max:255',
        'btn_text' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
    }

    $imageName = null;
    if ($request->hasFile('image')) {
        $imageName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('uploads/sliders'), $imageName);
    }

    Slider::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $imageName,
        'link' => $request->link,
        'btn_text' => $request->btn_text,
        'order' => $request->order ?? 0,
        'status' => $request->status ?? 1,
        'last_update' => $userAuth->name,
    ]);

    return response()->json(['status' => 'success', 'message' => 'Slider added successfully!']);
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
   public function edit(Slider $slider)
{
    return view('admin.slider.edit', compact('slider'));
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Slider $slider)
    {
        $userAuth = auth()->user();
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'order' => 'nullable|integer',
        'status' => 'nullable|in:0,1',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'link' => 'nullable|string|max:255',
        'btn_text' => 'nullable|string|max:255',
    ]);

    // Image handling
    if ($request->hasFile('image')) {
        if (File::exists(public_path('uploads/sliders/'.$slider->image))) {
            File::delete(public_path('uploads/sliders/'.$slider->image));
        }

        $filename = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads/sliders'), $filename);
        $validated['image'] = $filename;
    }
    $validated['last_update'] = $userAuth->name ?? '';
    $slider->update($validated);

    return response()->json(['status' => 'success', 'message' => 'Slider updated successfully!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Slider $slider)
    {
       try {
        // image delete
        if ($slider->image && File::exists(public_path('uploads/sliders/'.$slider->image))) {
            File::delete(public_path('uploads/sliders/'.$slider->image));
        }

        $slider->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Slider deleted successfully!'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }
    }


    public function sliderApi()
    {
        $sliders = Slider::where('status', 1)
            ->orderBy('order', 'asc')
            ->get()
            ->map(function ($slider) {
                return [
                    'id' => $slider->id,
                    'title' => $slider->title,
                    'btn_text' => $slider->btn_text,
                    'description' => $slider->description,
                    'image_url' => asset('uploads/sliders/' . $slider->image),
                    'link' => $slider->link ?? null,
                    'order' => $slider->order,
                ];
            });

        return response()->json([
            'status' => 'success',
            'count' => $sliders->count(),
            'data' => $sliders,
        ]);
    }
}
