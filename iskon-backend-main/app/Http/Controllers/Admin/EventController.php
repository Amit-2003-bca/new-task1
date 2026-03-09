<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Event;
use App\Http\Controllers\Controller;
use \Validator;
use Carbon\Carbon;
use App\Models\Admin\Location;
use App\Models\User;
use App\Models\Admin\EventType;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Events;
use App\Models\Admin\EventOrder;
use App\Models\Admin\EventCategory;
use Illuminate\Support\Facades\Response;
use App\Mail\EventTicketPurchased;
use Illuminate\Support\Facades\Mail;
use Hash;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:event-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:event-create', ['only' => ['store']]);
        $this->middleware('permission:event-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:event-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $search_key = $request->search_key;
        $search_status = $request->search_status;
		$today = now()->toDateString();
        $events = Event::where('is_delete', '0')
        ->when($search_key, function($query) use ($search_key) {
            $query->where('title', 'like', '%' . $search_key . '%');
        })
        ->when($search_status === '1' || $search_status === '0', function($query) use ($search_status) {
            $query->where('is_active', $search_status);
        })
        ->orderByRaw("
            CASE 
                WHEN (CASE WHEN single_day = 1 THEN date ELSE start_date END) >= ? THEN 0 
                ELSE 1 
            END ASC
        ", [$today])
        ->orderByRaw("
            CASE 
                WHEN (CASE WHEN single_day = 1 THEN date ELSE start_date END) >= ? 
                THEN (CASE WHEN single_day = 1 THEN date ELSE start_date END)
            END ASC
        ", [$today])
        ->orderByRaw("
            CASE 
                WHEN (CASE WHEN single_day = 1 THEN date ELSE start_date END) < ? 
                THEN (CASE WHEN single_day = 1 THEN date ELSE start_date END)
            END DESC
        ", [$today])
        ->paginate(10);

        if ($request->ajax()) {
            return view('admin.event_management.event.table', compact('events', 'search_key', 'search_status'));
        }

		// $events = Event::where('is_delete', '0')->orderBy('id', 'desc')->paginate(10);
        return view('admin.event_management.event.index', compact('events', 'search_key', 'search_status'), ['page_title' => 'Event List']);
    }

    public function create()
    {
        $event_categories = EventCategory::select('id', 'name')->where('is_delete', '0')->orderBy('name', 'asc')->get();

        return view('admin.event_management.event.create', compact('event_categories'), ['page_title' => 'Add Event']);
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
        $userAuth = auth()->user();
        $event = new Event;
        $event->title = $request->title;
        $event->slug = Str::slug($request->title);
        $event->short_description = $request->short_description;
        $event->description = $request->description;
        $imag = null;
        $images = [];
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $filename = time() . '_' . $file->getClientOriginalName();

                $path = Storage::disk('s3')->putFileAs(
                    "event_management/events",
                    $file,
                    $filename
                );

                $imagePath = Storage::disk('s3')->url($path);

                $images[] = $imagePath;
            }

            if (!empty($images[0])) {
                $imag = $images[0];
            }
        }
        $event->images = $images;
        $event->number_of_tickets = $request->number_of_tickets ?? '0';
		$event->user_price = $request->user_price ?? '0';
		$event->member_price = $request->member_price ?? '0';
        // $event->ticket_price = $request->ticket_price;
        $event->location_iframe = $request->location_iframe;
        $event->location = $request->location;
        if ($request->has('single_day')) {
            $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
            $event->date = $date;
			$event->start_date = $date;
            $event->single_day = '1';
        } else {
            $start_date = Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
            $end_date = Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d');
			$event->date = $start_date;
            $event->start_date = $start_date;
            $event->end_date = $end_date;
            $event->single_day = '0';
        }
        if (!$request->has('all_day')) {
            $event->start_time = $request->start_time;
            $event->end_time = $request->end_time;
            $event->all_day = '0';
        } else {
            $event->all_day = '1';
        }
        $event->category_ids = $request->category_ids;
        $event->seo_title = $request->seo_title;
        $event->last_update = $userAuth->name;
        $event->seo_description = $request->seo_description;
        if ($event->save()) {
            if(!empty($request->tickettype)){
            foreach ($request->tickettype as $i => $event_type) {

                $eventType = new EventType();
                $eventType->event_id = $event->id;
                // $eventType->bigcommerce_id = 0;
                $eventType->ticket_price = $request->ticket_price[$i];
                $eventType->title = $event_type;
                $eventType->tag = $request->ticket_tag[$i];
                $eventType->name = substr($request->title, 0, 150) . ' - ' . $event_type;


                // $eventType->bigcommerce_id =2;
                // $eventType->save();
                $field['name'] = $eventType->name;
                $field['type'] = "physical";
                $field['weight'] = 1;
                $field['price'] = (int) $request->ticket_price[$i];
                $field['custom_url']['url'] = $event->slug . '+' . strtolower($event_type);
                $field['custom_url']['is_customized'] = true;
                
                    }

                    $eventType->save();
                }
            }
            DB::commit();
             return redirect()->route('admin.events.index')
            ->with('success', 'Event Added Successfully!');
            } catch (\Exception $e) {
                DB::rollback();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Error: '.$e->getMessage());
    }
}

    public function duplicate($id)
    {
        $original = Event::with('eventType')->findOrFail($id); // include related types
        // dd($original);

        $newEvent = $original->replicate(); // clone the event
        $newEvent->title = $original->title . ' (Duplicate)';
        $newEvent->slug = Str::slug($newEvent->title . '-' . Str::random(5)); // unique slug
        $newEvent->save();

        // Clone associated ticket types
        foreach ($original->eventType as $originalType) {
            $newType = $originalType->replicate();
            $newType->event_id = $newEvent->id;
            $newType->name = $newEvent->title . ' - ' . $originalType->title;
            // aap yahan BigCommerce API se bhi naye product bana sakte ho
            $newType->save();
        }

        return redirect()->route('admin.events.index')->with('success', 'Event duplicated successfully!');
    }

    public function show(Request $request, Event $event)
    {
        return view('admin.event_management.event.show', compact('event'), ['page_title' => 'Show Event']);
    }

    public function edit(Event $event)
    {
        //dd($event->date);
        $event_categories = EventCategory::select('id', 'name')->where('is_delete', '0')->orderBy('name', 'asc')->get();
        $eventyype = EventType::where('event_id', $event->id)->orderBy('name', 'asc')->get();

        return view('admin.event_management.event.edit', compact('event', 'event_categories', 'eventyype'), ['page_title' => 'Edit Event']);
    }

    public function update(Request $request, Event $event)
{
    $userAuth = auth()->user();

    // ---------- BASIC FIELDS ----------
    $event->title = $request->title;
    $event->slug = \Str::slug($request->title);
    $event->short_description = $request->short_description;
    $event->description = $request->description;
    $event->number_of_tickets = $request->number_of_tickets;
    $event->user_price = $request->user_price;
    $event->location = $request->location;
    $event->category_ids = $request->category_ids;
    $event->seo_title = $request->seo_title;
    $event->seo_description = $request->seo_description;
    $event->last_update = $userAuth->name;

    // ---------- IMAGE UPLOAD (PUBLIC FOLDER) ----------
    $images = [];

    if ($request->oldImages) {
    $images = $request->oldImages;
}

    if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $filename = time().'_'.uniqid().'_'.$file->getClientOriginalName();

                $path = Storage::disk('s3')->putFileAs(
                    'event_management/events',
                    $file,
                    $filename
                );

                $imagePath = Storage::disk('s3')->url($path);

                $images[] = $imagePath;
            }
        }

    // ---------- MERGE OLD + NEW IMAGES ----------
   $event->images = $images;

    // ---------- DATE LOGIC ----------
    if ($request->has('single_day')) {
        $event->single_day = 1;
        $event->date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
        $event->start_date = null;
        $event->end_date = null;
    } else {
        $event->single_day = 0;
        $event->start_date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
        $event->end_date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d');
        $event->date = null;
    }

    // ---------- TIME LOGIC ----------
    if ($request->has('all_day')) {
        $event->all_day = 1;
        $event->start_time = null;
        $event->end_time = null;
    } else {
        $event->all_day = 0;
        $event->start_time = $request->start_time;
        $event->end_time = $request->end_time;
    }

    // ---------- SAVE ----------
    $event->save();

    return redirect()
        ->route('admin.events.index', ['page' => $request->page ?? 1])
        ->with('success', 'Event Updated Successfully!');
}

public function update_copy(Request $request, Event $event)
    {
       
        $userAuth = auth()->user();
        $event->title = $request->title;
        $event->slug = Str::slug($request->title);
        $event->short_description = $request->short_description;
        $event->description = $request->description;
        $imag = null;
		$images = array();
        
     if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $filename = time().'_'.uniqid().'_'.$file->getClientOriginalName();

                $path = Storage::disk('s3')->putFileAs(
                    'event_management/events',
                    $file,
                    $filename
                );

                $imagePath = Storage::disk('s3')->url($path);

                $images[] = $imagePath;
            }
        }
		
        $event->number_of_tickets = $request->number_of_tickets ?? '0';
        // $event->ticket_price = $request->ticket_price;
		$event->user_price = $request->user_price ?? '0';
		$event->member_price = $request->member_price ?? '0';
        $event->location = $request->location;
        if ($request->has('single_day')) {
            $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
           // dd($date);
            $event->date = $date;
            $event->single_day = '1';
        } else {
            $start_date = Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
            $end_date = Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d');
            $event->start_date = $start_date;
            $event->end_date = $end_date;
            $event->single_day = '0';
        }
        if (!$request->has('all_day')) {
            $event->start_time = $request->start_time;
            $event->end_time = $request->end_time;
            $event->all_day = '0';
        } else {
            $event->all_day = '1';
        }
        $event->category_ids = $request->category_ids;
        $event->seo_title = $request->seo_title;
        $event->seo_description = $request->seo_description;
        $event->last_update = $userAuth->name;
        if ($event->save() && !empty($request->tickettype)) {
            foreach ($request->tickettype as $i => $event_type) {

                if (!$request->bigcomm[$i]) {

                    $eventType = new EventType();
                    $eventType->event_id = $event->id;
                    $eventType->ticket_price = $request->ticket_price[$i];
                    $eventType->title = $event_type;
                    $eventType->tag = $request->ticket_tag[$i];
                    $eventType->name = substr($event->title, 0, 150) . ' - ' . $event_type;


                    // $eventType->bigcommerce_id =2;
                    // $eventType->save();
                    $field['name'] = $eventType->name;
                    $field['type'] = "physical";
                    $field['weight'] = 1;
                    $field['price'] = (int) $request->ticket_price[$i];
                    $field['custom_url']['url'] = $event->slug . '+' . strtolower($event_type);
                    $field['custom_url']['is_customized'] = true;


                    $eventType->bigcommerce_id = $result['data']['id'];
                    if ($imag && $eventType->bigcommerce_id) {
                        $field1['image_file'] = $imag;
                        $dataa1 = json_encode($field1);

                        $curl = curl_init();

                        curl_setopt_array($curl, [
                            CURLOPT_URL => " https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products/" . $eventType->bigcommerce_id . "/images",
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => "",
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "POST",
                            CURLOPT_SSL_VERIFYPEER => false,
                            CURLOPT_POSTFIELDS => $dataa1,
                            CURLOPT_HTTPHEADER => [
                                "Accept: application/json",
                                "Content-Type: application/json",
                                "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                            ],
                        ]);

                        $response1 = curl_exec($curl);
                        $err = curl_error($curl);

                        curl_close($curl);

                        if ($err) {
                            // dd($err);
                            // echo "cURL Error #:" . $err;
                        } else {
                            $result2 = json_decode($response1, true);
                            $eventType->bigcommerce_image_id = $result2['data']['id'];
                        }
                    }

                    $eventType->save();

                } else {
                    $eventType = EventType::where('bigcommerce_id', $request->bigcomm[$i])->first();
                    $eventType->event_id = $event->id;
                    $eventType->ticket_price = $request->ticket_price[$i];
                    $eventType->title = $event_type;
                    $eventType->tag = $request->ticket_tag[$i];
                    $eventType->name = substr($event->title, 0, 150) . ' - ' . $event_type;
                    $eventType->save();

                    // $eventType->bigcommerce_id =2;
                    // $eventType->save();
                    $field['name'] = $eventType->name;
                    $field['type'] = "physical";
                    $field['weight'] = 1;
                    $field['price'] = (int) $request->ticket_price[$i];
                    $field['custom_url']['url'] = $event->slug . '+' . strtolower($event_type);
                    $field['custom_url']['is_customized'] = true;
                    $dataa = json_encode($field);

                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products/" . $request->bigcomm[$i],
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "PUT",
                        CURLOPT_POSTFIELDS => $dataa,
                        CURLOPT_HTTPHEADER => [
                            "Accept: application/json",
                            "Content-Type: application/json",
                            "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    curl_close($curl);

                    if ($err) {
                        echo "cURL Error #:" . $err;
                    } else {
                        //  $result = json_decode($response, true);
                    }

                    $field2['image_url '] = $imag;


                    $dataa2 = json_encode($field2);

                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products/" . $request->bigcomm[$i] . "/images/" . $eventType->bigcommerce_image_id,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "PUT",
                        CURLOPT_POSTFIELDS => $dataa2,
                        CURLOPT_HTTPHEADER => [
                            "Accept: application/json",
                            "Content-Type: application/json",
                            "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    curl_close($curl);
                }
            }
        }
        $page = $request->get('page', 1);
        // dd($page);
        return redirect()->route('admin.events.index',compact('page'))->with('success', 'Event Updated Successfully!');
    }
    public function update_old(Request $request, Event $event)
    {
        $event->title = $request->title;
        $event->slug = Str::slug($request->title);
        $event->short_description = $request->short_description;
        $event->description = $request->description;
        $imag = null;
        
        if ($request->has('images')) {
            $images = array();
            foreach ($request->file('images') as $image) {
                array_push($images, imageUpload($image, 'event_management/events'));
                $imag = $image;
            }
            if(!empty($request->oldImages)){
                $event->images = array_merge($request->oldImages,$images);
            }else{
                $event->images = $images;
            }
          
        }
        $event->number_of_tickets = $request->number_of_tickets;
        // $event->ticket_price = $request->ticket_price;
		$event->user_price = $request->user_price;
		$event->member_price = $request->member_price;
        $event->location_iframe = $request->location_iframe;
        $event->location = $request->location;
        if ($request->has('single_day')) {
            $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
           // dd($date);
            $event->date = $date;
            $event->single_day = '1';
        } else {
            $start_date = Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
            $end_date = Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d');
            $event->start_date = $start_date;
            $event->end_date = $end_date;
            $event->single_day = '0';
        }
        if (!$request->has('all_day')) {
            $event->start_time = $request->start_time;
            $event->end_time = $request->end_time;
            $event->all_day = '0';
        } else {
            $event->all_day = '1';
        }
        $event->category_ids = $request->category_ids;
        $event->seo_title = $request->seo_title;
        $event->seo_description = $request->seo_description;
        if ($event->save() && !empty($request->tickettype)) {
            foreach ($request->tickettype as $i => $event_type) {

                if (!$request->bigcomm[$i]) {

                    $eventType = new EventType();
                    $eventType->event_id = $event->id;
                    $eventType->ticket_price = $request->ticket_price[$i];
                    $eventType->title = $event_type;
                    $eventType->tag = $request->ticket_tag[$i];
                    $eventType->name = substr($event->title, 0, 150) . ' - ' . $event_type;


                    // $eventType->bigcommerce_id =2;
                    // $eventType->save();
                    $field['name'] = $eventType->name;
                    $field['type'] = "physical";
                    $field['weight'] = 1;
                    $field['price'] = (int) $request->ticket_price[$i];
                    $field['custom_url']['url'] = $event->slug . '+' . strtolower($event_type);
                    $field['custom_url']['is_customized'] = true;

                    $dataa = json_encode($field);

                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products",
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "POST",
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_POSTFIELDS => $dataa,
                        CURLOPT_HTTPHEADER => [
                            "Accept: application/json",
                            "Content-Type: application/json",
                            "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    curl_close($curl);

                    if ($err) {
                        // dd($err);
                        // echo "cURL Error #:" . $err;
                    } else {
                        $result = json_decode($response, true);
                    }

                    $eventType->bigcommerce_id = $result['data']['id'];
                    if ($imag && $eventType->bigcommerce_id) {
                        $field1['image_file'] = $imag;
                        $dataa1 = json_encode($field1);

                        $curl = curl_init();

                        curl_setopt_array($curl, [
                            CURLOPT_URL => " https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products/" . $eventType->bigcommerce_id . "/images",
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => "",
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "POST",
                            CURLOPT_SSL_VERIFYPEER => false,
                            CURLOPT_POSTFIELDS => $dataa1,
                            CURLOPT_HTTPHEADER => [
                                "Accept: application/json",
                                "Content-Type: application/json",
                                "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                            ],
                        ]);

                        $response1 = curl_exec($curl);
                        $err = curl_error($curl);

                        curl_close($curl);

                        if ($err) {
                            // dd($err);
                            // echo "cURL Error #:" . $err;
                        } else {
                            $result2 = json_decode($response1, true);
                            $eventType->bigcommerce_image_id = $result2['data']['id'];
                        }
                    }

                    $eventType->save();

                } else {
                    $eventType = EventType::where('bigcommerce_id', $request->bigcomm[$i])->first();
                    $eventType->event_id = $event->id;
                    $eventType->ticket_price = $request->ticket_price[$i];
                    $eventType->title = $event_type;
                    $eventType->tag = $request->ticket_tag[$i];
                    $eventType->name = substr($event->title, 0, 150) . ' - ' . $event_type;
                    $eventType->save();

                    // $eventType->bigcommerce_id =2;
                    // $eventType->save();
                    $field['name'] = $eventType->name;
                    $field['type'] = "physical";
                    $field['weight'] = 1;
                    $field['price'] = (int) $request->ticket_price[$i];
                    $field['custom_url']['url'] = $event->slug . '+' . strtolower($event_type);
                    $field['custom_url']['is_customized'] = true;
                    $dataa = json_encode($field);

                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products/" . $request->bigcomm[$i],
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "PUT",
                        CURLOPT_POSTFIELDS => $dataa,
                        CURLOPT_HTTPHEADER => [
                            "Accept: application/json",
                            "Content-Type: application/json",
                            "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    curl_close($curl);

                    if ($err) {
                        echo "cURL Error #:" . $err;
                    } else {
                        //  $result = json_decode($response, true);
                    }

                    $field2['image_url '] = $imag;


                    $dataa2 = json_encode($field2);

                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products/" . $request->bigcomm[$i] . "/images/" . $eventType->bigcommerce_image_id,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "PUT",
                        CURLOPT_POSTFIELDS => $dataa2,
                        CURLOPT_HTTPHEADER => [
                            "Accept: application/json",
                            "Content-Type: application/json",
                            "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    curl_close($curl);
                }
            }
        }

        return redirect()->route('admin.events.index')->with('success', 'Event Updated Successfully!');
    }

    public function destroy(Event $event)
    {
        $event->is_delete = '1';

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/catalog/products/" . $event->bigcommerce_id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "DELETE",
            CURLOPT_HTTPHEADER => [
                "Accept: application/json",
                "Content-Type: application/json",
                "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {

        }

        $event->save();

        return back()->with('success', 'Event Deleted Successfully!');
    }

    public function toggleActive($id)
    {
        $event = Event::findOrFail($id);
        $event->update(['is_active' => !$event->is_active]);

        return response()->json(['status' => 'success', 'is_active' => $event->is_active , 'id' => $event->id]);
    }

    public function checkProductName(Request $request)
    {
        $existing = Event::where(['title' => $request->title, 'is_delete' => '0'])->first();
        if ($existing) {
            return response()->json(false);
        } else {
            return response()->json(true);
        }
    }

    public function event_history(Request $request)
{
    $users = User::all();
    $today = Carbon::today();

    // Events dropdown ke liye
    $events = Event::select('id', 'title')
       
        ->where('is_active', '1')
        ->where('is_delete', '0')
        ->orderBy('title', 'asc')
        ->get();

    // Orders query
    $ordersQuery = EventOrder::with(['event','user']);
    //     ->where(function($query) {
    //     $query->whereIn('status', ['paid', 'free']);
    // });

    if ($request->filled('status')) {
    $ordersQuery->where('status', $request->status);
    } else {
        // Agar status select nahi hai, dono show karein
        $ordersQuery->whereIn('status', ['paid', 'free']);
}
        // ->orderByDesc('purchased_at');

    // ✅ Event filter
    if ($request->filled('event_id')) {
        $ordersQuery->where('event_id', $request->event_id);
    }

    // ✅ Date filter
    if ($request->filled('from_date') && $request->filled('to_date')) {
        try {
            $from = \Carbon\Carbon::createFromFormat('d-m-Y', $request->from_date)->startOfDay();
            $to   = \Carbon\Carbon::createFromFormat('d-m-Y', $request->to_date)->endOfDay();

            $ordersQuery->whereBetween('purchased_at', [$from, $to]);
        } catch (\Exception $e) {
            return back()->with('error', 'Invalid date format. Please use MM-DD-YYYY.');
        }
    }

    // ✅ Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $ordersQuery->where(function($q) use ($search) {
            $q->whereHas('user', function($u) use ($search) {
                $u->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })
            ->orWhereHas('event', function($e) use ($search) {
                $e->where('title', 'like', "%{$search}%");
            });
        });
    }

    // ✅ Pagination
    $perPage = $request->input('per_page', 10);
    $orders = $ordersQuery->paginate($perPage)->appends($request->all());

    return view('admin.event_management.event.orderHistory', compact('orders','users','events'));
}



	
	public function event_history_working(Request $request){
		 $user = $request->user();
		 $users = User::all();
         $today = Carbon::today();
         $events = Event::select('id', 'title')->where(function($query) use ($today) {
            $query->whereDate('date', '>=', $today)
                ->orWhereDate('start_date', '>=', $today);
        })
        ->where('is_active', 1)
        ->orWhere('is_delete', 0)
        ->orderBy('title', 'asc')
        ->get();
        // dd($events);
		 $orders = EventOrder::with(['event','user'])
                ->where('status', 'paid')
                ->orWhere('status', 'free')
                ->orderByDesc('purchased_at')
                ->get();
		return view('admin.event_management.event.orderHistory',compact('orders','users','events'));
		return response()->json(['data' => $orders]);
	}

    public function availabilityTicket(Request $request,$id){
         $event = Event::select('number_of_tickets', 'user_price', 'member_price')->findOrFail($id);
         $user = null;
         
        if ($request->has('user_id') && $request->user_id) {
            $user = \App\Models\User::find($request->user_id);
        }

        $price = $event->getPriceForUser($user);
        // dd($price);
        return response()->json([
        'number_of_tickets' => $event->number_of_tickets,
        'price' => $price,
    ]);
    }

    public function exportEventOrdersCSV(Request $request)
{
    $ordersQuery = EventOrder::with(['event','user']);

    // Status filter
    if($request->filled('status')){
        $ordersQuery->where('status', $request->status);
    } else {
        $ordersQuery->whereIn('status',['paid','free']);
    }

    // Event filter
    if($request->filled('event_id')){
        $ordersQuery->where('event_id', $request->event_id);
    }

    // Date filter
    if($request->filled('from_date') && $request->filled('to_date')){
        try{
            $from = \Carbon\Carbon::createFromFormat('d-m-Y',$request->from_date)->startOfDay();
            $to = \Carbon\Carbon::createFromFormat('d-m-Y',$request->to_date)->endOfDay();
            $ordersQuery->whereBetween('purchased_at', [$from,$to]);
        }catch(\Exception $e){
            return back()->with('error','Invalid date format. Use MM-DD-YYYY');
        }
    }

    // Search filter (user/event)
    if($request->filled('search')){
        $search = $request->search;
        $ordersQuery->where(function($q) use ($search){
            $q->whereHas('user', function($u) use ($search){
                $u->where('first_name','like',"%{$search}%")
                  ->orWhere('last_name','like',"%{$search}%")
                  ->orWhere(DB::raw("CONCAT(first_name,' ',last_name)"), 'like', "%{$search}%")
                  ->orWhere('email','like',"%{$search}%");
            })->orWhereHas('event', function($e) use ($search){
                $e->where('title','like',"%{$search}%");
            });
        });
    }

    $orders = $ordersQuery->orderByDesc('purchased_at')->get();

    $fileName = 'event_orders_history_' . date('Y-m-d_H-i-s') . '.csv';

    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $columns = ['User Name', 'Email', 'Event Name', 'Quantity', 'Amount', 'Payment Date',
     'Currency','Paypal Order Id','Payment Method', 'Transaction ID', 'Card Number',
     'Check Number','Status',
     'Check Date',
    'Check Amount ($)',
    'Cash Amount ($)',
    'Card Amount ($)',
    'Toward Membership ($)',
    'Toward Donation ($)',
    'Toward Store ($)',
    'Miscellaneous ($)',
     'Notes'];

    $callback = function() use ($orders, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($orders as $order) {
            $check_date = $order->check_date ? \Carbon\Carbon::parse($order->check_date)->format('d-m-Y') : '';
            fputcsv($file, [
                $order->user ? $order->user->prefix . ' ' . $order->user->first_name . ' ' . $order->user->last_name : ' ',
                $order->user->email ?? ' ',
                $order->event->title ?? ' ',
                $order->qty ?? '0',
                $order->amount ?? '0',
                \Carbon\Carbon::parse($order->purchased_at)->format('m/d/Y'),
                $order->currency ?? ' ',
                $order->paypal_order_id ?? ' ',
                $order->payment_gateway ?? ' ',
                $order->paypal_capture_id ?? ' ',
                $order->card_number ?? ' ',
                $order->check_number ?? ' ',
                ucfirst($order->status),
                $check_date ?? ' ',
                $order->check_amount ?? ' ',
                $order->cash_amount ?? ' ',
                $order->card_amount ?? ' ',
                $order->toward_membership ?? ' ',
                $order->toward_donation ?? ' ',
                $order->toward_store ?? ' ',
                $order->miscellaneous ?? ' ',
                $order->admin_notes ?? ' ',
            ]);
        }

        fclose($file);
    };

    return Response::stream($callback, 200, $headers);
}


    public function exportEventOrdersCSV_working()
{
    $orders = EventOrder::with(['event','user'])
        ->whereIn('status', ['paid', 'free'])
        ->orderByDesc('purchased_at')
        ->get();

    $fileName = 'event_orders_history_' . date('Y-m-d_H-i-s') . '.csv';
    
    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $columns = ['User Name', 'Email', 'Event Name', 'Quantity', 'Amount', 'Payment Date',
     'Currency','Paypal Order Id','Payment Method', 'Transaction ID', 'Card Number',
     'Check Number','Status',
     'Check Date',
    'Check Amount ($)',
    'Cash Amount ($)',
    'Card Amount ($)',
    'Toward Membership ($)',
    'Toward Donation ($)',
    'Toward Store ($)',
    'Miscellaneous ($)',
     'Notes'];

    $callback = function() use ($orders, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($orders as $order) {
            $check_date = $order->check_date ? \Carbon\Carbon::parse($order->check_date)->format('d-m-Y') : '';
            fputcsv($file, [
                $order->user ? $order->user->prefix . ' ' . $order->user->first_name . ' ' . $order->user->last_name : ' ',
                $order->user->email ?? ' ',
                $order->event->title ?? ' ',
                $order->qty ?? '0',
                $order->amount ?? '0',
                \Carbon\Carbon::parse($order->purchased_at)->format('m/d/Y'),
                $order->currency ?? ' ',
                $order->paypal_order_id ?? ' ',
                $order->payment_gateway ?? ' ',
                $order->paypal_capture_id ?? ' ',
                $order->card_number ?? ' ',
                $order->check_number ?? ' ',
                ucfirst($order->status),

                $check_date ?? ' ',
                $order->check_amount ?? ' ',
                $order->cash_amount ?? ' ',
                $order->card_amount ?? ' ',
                $order->toward_membership ?? ' ',
                $order->toward_donation ?? ' ',
                $order->toward_store ?? ' ',
                $order->miscellaneous ?? ' ',

                $order->admin_notes ?? ' ',
            ]);
        }

        fclose($file);
    };

    return Response::stream($callback, 200, $headers);
}

public function exportCSV(Request $request)
{
    $fileName = 'events.csv';
    $events = Event::where('is_delete', '0')->get();
    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0",
    ];

    $columns = ['ID', 'Title', 'Short Description','Description', 'Location', 'Start Date',
     'End Date', 'Ticket Price', 'User Price', 'Member Price', 'Total Tickets', 
     'Remaining Tickets', 'Status'];

    $callback = function () use ($events, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($events as $event) {
            fputcsv($file, [
                $event->id,
                $event->title,
                $event->short_description,
                strip_tags($event->description),
                $event->location,
                \Carbon\Carbon::parse($event->start_date ?? $event->date)->format('d-m-Y'),
                \Carbon\Carbon::parse($event->end_date ?? $event->date)->format('d-m-Y'),
                $event->ticket_price,
                $event->user_price,
                $event->member_price,
                $event->number_of_tickets,
                $event->tickets_remaining,
                $event->is_active ? 'Published' : 'Unpublished'
            ]);
        }

        fclose($file);
    };

    return Response::stream($callback, 200, $headers);
}    


public function storeEventTicketSaleFromAdmin(Request $request)
{
    // dd($request->all());
    //  dd($request->user_type);
    $userAuth = auth()->user();
    $request->validate([
        'user_type'         => 'required|in:new,existing',
        'event_id'          => 'required|exists:events,id',
        'qty'               => 'required|integer|min:1',
        'price'             => 'required|numeric|min:0',
        'payment_gateway'    => 'required|in:cash,card,check,comp',

        // Cash case
        'cash_amount' => 'required_if:payment_gateway,cash|nullable|numeric',

        // Card case
        'card_number' => 'required_if:payment_gateway,card|nullable|string|max:16',
        'card_amount' => 'required_if:payment_gateway,card|nullable|numeric',

        // Check case
        'check_number' => 'required_if:payment_gateway,check|nullable|string|max:6',
        'check_date'   => 'required_if:payment_gateway,check|nullable|string',
        'check_amount' => 'required_if:payment_gateway,check|nullable|numeric',
        'paid_at'           => 'required|date_format:d-m-Y',

        // Existing user
        'existing_user_id'  => 'nullable|exists:users,id',

        // New user fields
        'first_name'        => 'nullable|string',
        'last_name'         => 'nullable|string',
        'email' => [
        'required',
        'email',
        
    ],
        'username'          => [
            'required_if:user_type,new',
            'string',
            Rule::unique('users', 'username')->ignore($request->existing_user_id),
        ],
        'phone' => [
        'required',
        'regex:/^(\(\d{3}\)\s?\d{3}-\d{4}|\d{3}-\d{3}-\d{4}|\d{10})$/'
		],
        'city'              => 'nullable|string',
        'state'             => 'nullable|string',
        'postal_code' => ['nullable', 'regex:/^\d{5}(-\d{4})?$/'],
        'address1'          => 'nullable|string',
        'admin_notes'          => 'nullable|string',
        'card_number'       => 'nullable|string|max:16',
        'check_number'      => 'nullable|string|max:16',
    ], [
        'username.required_if' => 'Username is required for new users.',
        'username.unique' => 'Username already exists.',
        'email.regex' => 'Enter a valid email (e.g., user@gmail.com, user@yahoo.com, user@domain.in).',
		'phone.regex' => 'Enter a valid phone number (e.g., 1234567890 or (123) 456-7890).',
		'postal_code.regex' => 'Enter a valid Postal code (e.g., 12345 or 12345-6789).',
    ]);

    DB::beginTransaction();

    try {
        $userId = null;
       
        if ($request->user_type === 'existing') {
            $userId = $request->existing_user_id;
        } else {
            // Create new user
            $user = User::create([
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'email'         => $request->email,
                'username'      => $request->username,
                'mobile_number' => $request->phone,
                'city' => $request->new_user_city ?? $request->city,
                'state' =>$request->new_user_state ?? $request->state,
                'country' => $request->new_user_country ?? $request->country,
                'postal_code'   => $request->new_postal_code ?? $request->postal_code,
                'address'       => $request->address1,
                'password'      => Hash::make('Scchs@12345'), // default password new_postal_code
            ]);
            $userId = $user->id;
        }
        // dd($userId);
        // Format date
        $paid_at = Carbon::createFromFormat('d-m-Y', $request->paid_at)->format('Y-m-d');

        // Get event and lock it
        $event = Event::where('id', $request->event_id)->lockForUpdate()->firstOrFail();

        // Check if tickets are available
         if ($request->qty > $event->number_of_tickets) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Not enough tickets available.'
            ], 400);
        }


        // Calculate amount
        $amount = $request->qty * $request->price;
        $check_date = null;
        if (!empty($request->check_date)) {
            $check_date = Carbon::createFromFormat('d-m-Y', $request->check_date)->format('Y-m-d');
        }
        // Create ticket order manually
        $order = EventOrder::create([
            'event_id'       => $event->id,
            'user_id'        => $userId,
            'qty'            => $request->qty,
            'ticket_price'   => $request->price,
            'amount'         => $amount,
            'status'         => 'paid',
            'purchased_at'   => $paid_at,
            'payment_gateway'   => $request->payment_gateway,
            'card_number'     => $request->card_number,
            'check_number'    => $request->check_number,

            'cash_amount' => $request->cash_amount ?? ' ',
            'card_amount' => $request->card_amount ?? ' ',
            'toward_membership' => $request->toward_membership ?? ' ',
            'toward_donation' => $request->toward_donation ?? ' ',
            'toward_store' => $request->toward_store ?? ' ',
            'miscellaneous' => $request->miscellaneous ?? ' ',
            'last_update' => $userAuth->name ?? ' ',
			'check_date' => $check_date ?: null,
            'check_amount' => $request->check_amount ?? '00.00',

            'admin_notes'    => $request->admin_notes,
            'paypal_payload' => json_encode([
                'payment_gateway' => $request->payment_gateway,
                'card_number'     => $request->card_number,
                'check_number'    => $request->check_number
            ]),
        ]);
        
        // Decrement ticket count
        $event->decrement('number_of_tickets', $request->qty);

        // Send email
        if ($request->email) {
            Mail::to($request->email)->send(new EventTicketPurchased($order));
        }

        DB::commit();

       return response()->json([
            'status' => 'success',
            'message' => 'Event ticket Booked successfully sold.'
        ]);

    } catch (\Throwable $e) {
        DB::rollBack();
         return response()->json([
            'status' => 'error',
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}


public function search(Request $request)
{
    $search = $request->q;

    $users = \App\Models\User::select("id", "first_name", "last_name", "email")
     ->where('status', 'unblock')
        ->where(function ($query) use ($search) {
            $query->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
        })
        ->paginate(100);

    $formattedUsers = [];

    foreach ($users as $user) {
        $formattedUsers[] = [
            "id" => $user->id,
            "text" => "{$user->first_name} {$user->last_name} ({$user->email})"
        ];
    }

    return response()->json($formattedUsers);
}


public function event_history_update(Request $request){
   
    // Find the payment record
    $userAuth = auth()->user();
    $paymentData = EventOrder::find($request->id);

    if (!$paymentData) {
        return back()->with('error', 'Payment record not found.');
    }

    // Convert paid_at from MM-DD-YYYY to Y-m-d
    if ($request->filled('purchased_at')) {
        $request->merge([
            'purchased_at' => \Carbon\Carbon::createFromFormat('d-m-Y', $request->purchased_at)->format('Y-m-d')
        ]);
    }

    // Convert check_date from MM-DD-YYYY to Y-m-d
    if ($request->filled('check_date')) {
        $request->merge([
            'check_date' => \Carbon\Carbon::createFromFormat('d-m-Y', $request->check_date)->format('Y-m-d')
        ]);
    }

    // Validate the request
    $request->validate([
        'payment_gateway' => 'nullable|string',
        'paypal_capture_id' => 'nullable|string',
        'card_number' => 'nullable|string',
        'card_amount' => 'nullable|numeric',
        'cash_amount' => 'nullable|numeric',
        'check_number' => 'nullable|string',
        'check_amount' => 'nullable|numeric',
        'check_date' => 'nullable|string',
        'amount' => 'nullable|numeric',
        'toward_donation' => 'nullable|numeric',
        'toward_store' => 'nullable|numeric',
        'toward_membership' => 'nullable|numeric',
        'miscellaneous' => 'nullable|numeric',
        'payment_status' => 'nullable|string',
        'purchased_at' => 'nullable|date',
    ]);

    // Update the payment
    // dd($request->all());
    $request->merge(['last_update' => $userAuth->name]);
    $paymentData->update($request->all());

    return back()->with('success', 'Payment details updated successfully!');
}

}
