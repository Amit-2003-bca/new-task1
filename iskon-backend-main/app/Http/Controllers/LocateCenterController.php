<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LocateCenter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Facility;
use Illuminate\Support\Facades\Storage;
use Webpatser\Countries\Countries;


class LocateCenterController extends Controller
{
    public function index(Request $request)
{
    $query = LocateCenter::query();

    // search name or phone
    if ($request->search) {
        $query->where(function($q) use ($request){
            $q->where('name','like','%'.$request->search.'%')
              ->orWhere('phone','like','%'.$request->search.'%');
        });
    }

    // state filter
    if ($request->state) {
        $query->where('state',$request->state);
    }

    // city filter
    if ($request->city) {
        $query->where('city',$request->city);
    }

    // status filter
    if ($request->status !== null && $request->status !== '') {
        $query->where('status',$request->status);
    }

    $centers = $query->latest()->paginate(10);

    $facilities = Facility::where('status',1)->get();

    return view('admin.locate_center.index', compact('centers','facilities'));
}

    public function store(Request $request)
{
    
    try {

        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'address'       => 'required|string|max:500',
            'phone'         => 'required|string',
            'map_path'     => 'nullable|string',
            'time_from'     => 'required',
            'time_to'       => 'required',
            'state'       => 'required',
            'city'       => 'required',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png',
            'facility_ids'  => 'required|array',
            'facility_ids.*'=> 'exists:facilities,id',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        // Image Upload
        $imagePath = null;

       
        if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = Storage::disk('s3')->putFileAs("location", $file, $filename);
                $imagePath = Storage::disk('s3')->url($path);
    
            }

       $center = LocateCenter::create([
            'name'      => $request->name,
            'address'   => $request->address,
            'phone'     => $request->phone,
            'time_from' => $request->time_from,
            'time_to'   => $request->time_to,
            'state'      => $request->state,
            'city'      => $request->city,
            'map_path'      => $request->map_path,
            'image'     => $imagePath,
            'status'    => $request->status ?? 1,
            'facilities' => $request->facility_ids
        ]);

         // ✅ Attach Facilities (Pivot Table)
        // $center->facilities()->attach($request->facility_ids);

        DB::commit();

        return response()->json([
            'status'  => true,
            'message' => 'Center added successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        Log::error('Center Store Error: '.$e->getMessage());

        return response()->json([
            'status'  => false,
            'message' => 'Something went wrong. Please try again.'.$e->getMessage(),
            'line'    => $e->getLine(),
            'file'    => $e->getFile()
        ], 500);
    }
}

    public function edit($id)
    {
        $center = LocateCenter::findOrFail($id);

        return response()->json([
            'status' => true,
            'data'   => $center
        ]);
    }

   public function update(Request $request)
{
    // dd($request->all());
    $validator = Validator::make($request->all(), [
        'name'           => 'required|string|max:255',
        'address'        => 'required|string|max:500',
        'phone'          => 'required|string',
        'map_path'       => 'nullable|string',
        'time_from'      => 'required',
        'time_to'        => 'required',
        'state'          => 'required',
        'city'           => 'required',
        'image'          => 'nullable|image|mimes:jpg,jpeg,png',
        'facility_ids'   => 'required|array',
        'facility_ids.*' => 'exists:facilities,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    DB::beginTransaction();

    try {

        $center = LocateCenter::findOrFail($request->id);

        $imagePath = $center->image;

        /** IMAGE UPDATE */
        if ($request->hasFile('image')) {

            /** DELETE OLD IMAGE */
            if (!empty($center->image)) {

                $oldPath = parse_url($center->image, PHP_URL_PATH);
                $oldPath = ltrim($oldPath, '/');

                if (!empty($oldPath)) {
                    Storage::disk('s3')->delete($oldPath);
                }
            }

            /** UPLOAD NEW IMAGE */
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();

            $path = Storage::disk('s3')->putFileAs('location', $file, $filename);

            $imagePath = Storage::disk('s3')->url($path);
        }

        /** UPDATE CENTER */
        $center->update([
            'name'       => $request->name,
            'address'    => $request->address,
            'phone'      => $request->phone,
            'time_from'  => $request->time_from,
            'time_to'    => $request->time_to,
            'state'      => $request->state,
            'city'       => $request->city,
            'map_path'   => $request->map_path,
            'image'      => $imagePath,
            'facilities' => $request->facility_ids,
        ]);

        DB::commit();

        return response()->json([
            'status'  => true,
            'message' => 'Center updated successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status'  => false,
            'message' => $e->getMessage() ? 'Something went wrong' : $e->getMessage(),
            'line'    => $e->getLine(),
            'file'    => $e->getFile()
        ], 500);
    }
}

public function update_old(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name'          => 'required|string|max:255',
        'address'       => 'required|string|max:500',
        'phone'         => 'required|string',
        'map_path'     => 'nullable|string',
        'time_from'     => 'required',
        'time_to'       => 'required',
        'state'       => 'required',
        'city'       => 'required',
        'image'         => 'nullable|image|mimes:jpg,jpeg,png',
        'facility_ids'  => 'required|array',
        'facility_ids.*'=> 'exists:facilities,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    DB::beginTransaction();

    try {

        $center = LocateCenter::findOrFail($request->id);

        $imagePath = $center->image;
        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $path = Storage::disk('s3')->putFileAs("location", $file, $filename);
            $imagePath = Storage::disk('s3')->url($path);
        }

        $center->update([
            'name'       => $request->name,
            'address'    => $request->address,
            'phone'      => $request->phone,
            'time_from'  => $request->time_from,
            'time_to'    => $request->time_to,
            'state'      => $request->state,
            'city'      => $request->city,
            'map_path'      => $request->map_path,
            'image'      => $imagePath,
            'facilities' => $request->facility_ids,
        ]);

        DB::commit();

        return response()->json([
            'status'  => true,
            'message' => 'Center updated successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status'  => false,
            'message' => 'Something went wrong'
        ], 500);
    }
}

public function destroy($id)
{
    try {

        $center = LocateCenter::findOrFail($id);

        // Optional: Delete image from S3
        if ($center->image) {

            $path = parse_url($center->image, PHP_URL_PATH);
            $path = ltrim($path, '/');

            Storage::disk('s3')->delete($path);
        }

        $center->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Center deleted successfully'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status'  => false,
            'message' => 'Something went wrong'
        ], 500);
    }
}

public function updateStatus(Request $request)
{
    try {

        $center = LocateCenter::findOrFail($request->id);

        $center->status = $center->status == 1 ? 0 : 1;
        $center->save();

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully',
            'new_status' => $center->status
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}
 
}
