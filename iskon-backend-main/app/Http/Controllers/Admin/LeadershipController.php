<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LeadershipController extends Controller
{
    public function index(Request $request)
{
    $query = Leader::query();

    if ($request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    if ($request->designation) {
        $query->where('designation', 'like', '%' . $request->designation . '%');
    }

    if ($request->status !== null && $request->status !== '') {
        $query->where('status', $request->status);
    }

    $leaders = $query->orderBy('position_order')->paginate(5);

    return view('admin.leadership.index', compact('leaders'));
}

        public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'short_intro' => 'nullable|string',
            'biography' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:0,1',
            'position_order' => 'nullable|integer'
        ]);

        DB::beginTransaction();

        try {

            // Image Upload to S3
            if ($request->hasFile('profile_image')) {

                $file = $request->file('profile_image');

                // Unique file name generate
                $fileName =  Str::uuid() . '.' . $file->getClientOriginalExtension();

                // Upload to S3
                $path = Storage::disk('s3')->putFileAs("leaders", $file, $fileName);

                // Store full URL
                $validated['profile_image'] = Storage::disk('s3')->url($path);
            }
            $validated['position_order'] = '0';
            $leader = Leader::create($validated);

            DB::commit();

            return response()->json([
            'status' => true,
            'message' => 'Leader Created Successfully!',
            'data' => $leader
        ]);

        } catch (\Exception $e) {

            DB::rollBack();

             return response()->json([
            'status' => false,
            'message' => 'Something went wrong!',
            'error_message' => $e->getMessage(),
        ], 500);
        }
    }

    public function edit($id)
    {
        $leader = Leader::findOrFail($id);

        return response()->json([
            'status' => true,
            'leader' => $leader
        ]);
    }

    public function update(Request $request, $id)
    {
        $leader = Leader::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'short_intro' => 'nullable|string',
            'biography' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|in:0,1',
            'position_order' => 'nullable|integer'
        ]);

        DB::beginTransaction();

        try {

            if ($request->hasFile('profile_image')) {

                // old image delete
                if ($leader->profile_image) {
                    Storage::disk('s3')->delete($leader->profile_image);
                }

                $file = $request->file('profile_image');
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $path = Storage::disk('s3')->putFileAs("leaders", $file, $fileName);
                // dd(Storage::disk('s3')->url($path));
                $validated['profile_image'] = Storage::disk('s3')->url($path);
            }

            $leader->update($validated);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Leader Updated Successfully!',
                'leader' => $leader
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
{
    $leader = Leader::findOrFail($id);

    DB::beginTransaction();

    try {

        // S3 image delete
        if ($leader->profile_image) {
            Storage::disk('s3')->delete($leader->profile_image);
        }

        // Database delete
        $leader->delete();

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Leader deleted successfully!'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => 'Delete failed!',
            'error' => $e->getMessage()
        ], 500);
    }
}


    // public function store(Request $request)
    // {
        
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'designation' => 'required|string|max:255',
    //         'short_intro' => 'nullable|string',
    //         'biography' => 'nullable|string',
    //         'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    //         'status' => 'required|in:Active,Inactive',
    //         'position_order' => 'nullable|integer'
    //     ]);

    //     $imagePath = null;

    //     if ($request->hasFile('profile_image')) {
    //         $imagePath = $request->file('profile_image')->store('leaders', 'public');
    //     }

    //     Leader::create([
    //         'name' => $request->name,
    //         'designation' => $request->designation,
    //         'short_intro' => $request->short_intro,
    //         'biography' => $request->biography,
    //         'profile_image' => $imagePath,
    //         'status' => $request->status,
    //         'position_order' => $request->position_order,
    //     ]);

    //     return redirect()->back()->with('success', 'Leader Created Successfully!');
    // }

    public function updateStatus(Request $request)
{
    try {

        $leader = Leader::findOrFail($request->id);

        // toggle status
        $leader->status = $leader->status == 0 ? 1 : 0;
        $leader->save();

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully',
            'new_status' => $leader->status
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}
}
