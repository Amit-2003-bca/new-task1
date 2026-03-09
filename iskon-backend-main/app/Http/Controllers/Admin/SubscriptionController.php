<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\Subscription;
use App\Http\Controllers\Controller;

class SubscriptionController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:plan-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:plan-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:plan-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:plan-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = Subscription::orderBy('id','desc')->latest()->get();
        return view('admin.subscription.index',compact('data'));
    }

    public function create()
    {
        $allPlans = Subscription::orderBy('display_order', 'asc')->get();
        return view('admin.subscription.create',compact('allPlans'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
		 try {
        $request->validate([
            'name' => 'required|unique:subscriptions|max:255',
            'mrp' => 'nullable|numeric',
            'status' => 'nullable',
            'is_lifetime' => 'nullable',
            'allow_member' => 'nullable',
            'sale_price' => 'nullable|numeric',
            'monthly_price' => 'required|numeric',
            'duration_days' => 'nullable|numeric',
            'statuses' => 'nullable|array',
            'description' => [
                'nullable',
                'array',
                function ($attribute, $value, $fail) {
                    if (is_array($value)) {
                        $totalWords = 0;
                        foreach ($value as $desc) {
                            // Remove HTML tags before counting words
                            $totalWords += str_word_count(strip_tags($desc));
                        }
                        if ($totalWords > 300) {
                            $fail('The total description must not exceed 300 words. Currently: ' . $totalWords);
                        }
                    }
                },
            ],
        ]);
        $authName = auth()->user()->name;
        // dd($authName);
        $descriptions = [];
        foreach ($request->description as $key => $desc) {
            $item['descriptions'] = $desc;
            $item['status'] = $request->statuses[$key] ?? null;
            $descriptions[] = $item;
        }
        // dd(json_encode($descriptions));
         $afterPlanId = $request->after_plan;
         if ($afterPlanId) {
            $afterPlan = Subscription::find($afterPlanId);
            $newOrder = $afterPlan->display_order + 1;

            // Shift all plans which are after this
            Subscription::where('display_order', '>=', $newOrder)
                ->increment('display_order');
        } else {
            // If top me rakhna hai to sabko +1 karke new plan ko 1 kar do
            Subscription::increment('display_order');
            $newOrder = 1;
        }
   
        Subscription::updateOrCreate(
            [
                'id'=>$request->id
            ],[
                'name'=>$request->name,
                'mrp' => $request->mrp,
                'price' => $request->sale_price,
                'monthly_price' => $request->monthly_price,
                'duration_days' => $request->duration_days,
				'allow_member' => $request->allow_member,
                'items' => json_encode($descriptions),
                'status' => $request->status,
                'is_lifetime' => $request->is_lifetime,
                'last_update' => $authName,
                'display_order' => $newOrder,
            ]
        );
        if($request->id){
            $msg = 'Subscription updated successfully.';
        }else{
            $msg = 'Subscription created successfully.';
        }
        return redirect()->route('admin.subscription.index')->with('success',$msg);
			 } catch (\Exception $e) {
       
        return redirect()->back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
    }

    public function update(Request $request, Subscription $subscription)
{
    // dd($request->all());
    try {
        $authName = auth()->user()->name;

        $oldOrder = $subscription->display_order;
        $afterPlanId = $request->after_plan;

        // ================= ORDER LOGIC =================
        $afterPlanId = $request->after_plan;

// Agar kuch select hi nahi kiya → order same rahe
if ($afterPlanId === null || $afterPlanId === '') {
    $newOrder = $subscription->display_order;

}
// Sirf tab top par bhejo jab explicitly "top" ho
elseif ($afterPlanId === 'top') {

    Subscription::where('id', '!=', $subscription->id)
        ->where('display_order', '<', $oldOrder)
        ->increment('display_order');

    $newOrder = 1;

}
else {

    $afterPlan = Subscription::find($afterPlanId);

    if (!$afterPlan) {
        return back()->with('error', 'Invalid plan selected');
    }

    $newOrder = $afterPlan->display_order + 1;

    if ($newOrder > $oldOrder) {
        Subscription::where('id', '!=', $subscription->id)
            ->whereBetween('display_order', [$oldOrder + 1, $newOrder])
            ->decrement('display_order');
    } else {
        Subscription::where('id', '!=', $subscription->id)
            ->whereBetween('display_order', [$newOrder, $oldOrder - 1])
            ->increment('display_order');
    }
}


        // ================= UPDATE DATA =================
        $subscription->name = $request->name;
        $subscription->mrp = $request->mrp;
        $subscription->price = $request->sale_price;
        $subscription->monthly_price = $request->monthly_price;
        $subscription->allow_member = $request->allow_member;
        $subscription->status = $request->status;
        $subscription->last_update = $authName;
        $subscription->display_order = $newOrder;

        if ($request->is_lifetime == 1) {
            $subscription->duration_days = 0;
        } else {
            $subscription->duration_days = $request->duration_days;
        }

        $subscription->is_lifetime = $request->is_lifetime ?? 0;

        // Descriptions
        $descriptions = [];
        foreach ($request->description as $key => $desc) {
            $descriptions[] = [
                'descriptions' => $desc,
                'status' => $request->statuses[$key] ?? null,
            ];
        }

        $subscription->items = json_encode($descriptions);
        $subscription->save();

        return redirect()
            ->route('admin.subscription.index')
            ->with('success', 'Subscription updated successfully');

    } catch (\Exception $e) {
        return back()
            ->withInput()
            ->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


    public function update_old(Request $request, Subscription $subscription)
    {
        // dd($request->all());
         try {
        $authName = auth()->user()->name;
        $oldOrder = $subscription->display_order;
        $afterPlanId = $request->after_plan;
        if ($afterPlanId) {
            $afterPlan = Subscription::find($afterPlanId);
            $newOrder = $afterPlan->display_order + 1;

            // Shift sab plans jinke order >= newOrder
            Subscription::where('id', '!=', $subscription->id)
                ->where('display_order', '>=', $newOrder)
                ->increment('display_order');
        } else {
            // Agar user "Show at Top" select kare to top pe bhej do
            Subscription::where('id', '!=', $subscription->id)
                ->increment('display_order');
            $newOrder = 1;
        }
        // $auth = auth()->user()->email;
        $subscription->name = $request->name;
        $subscription->mrp = $request->mrp;
        $subscription->price = $request->sale_price;
        $subscription->monthly_price = $request->monthly_price;
        $subscription->duration_days = $request->duration_days;
        $subscription->allow_member = $request->allow_member;
        $subscription->status = $request->status;
        $subscription->last_update = $authName;
        $subscription->display_order = $newOrder;

        if ($request->is_lifetime == 1) {
        $subscription->duration_days = 0;
        } else {
            $subscription->duration_days = $request->duration_days;
        }
    
        $subscription->is_lifetime = $request->is_lifetime ?? 0;
        $descriptions = [];
        foreach ($request->description as $key => $desc) {
            $item['descriptions'] = $desc;
            $item['status'] = $request->statuses[$key] ?? null; // 👈 avoids error
            $descriptions[] = $item;
        }
    
        $subscription->items = json_encode($descriptions);
    
        $subscription->save();
    
        return redirect()->route('admin.subscription.index')->with('success', 'Subscription updated successfully');
        } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Something went wrong: ' . $e->getMessage());
    }
    }
    


    public function update300425(Request $request, Subscription $subscription)
    {
        // $subscription = new Subscription();
        $subscription = Subscription::find($request->id);
        dd($subscription);
        $subscription->name = $request->name;
        $subscription->mrp = $request->mrp;
        $subscription->price = $request->sale_price;
        $subscription->monthly_price = $request->monthly_price;
        
        // Encode the description and status arrays as JSON
        $descriptions = [];
        foreach($request->description as $key => $desc){
            $item['descriptions'] = $desc;
            $item['status'] = $request->statuses[$key];
            $descriptions[] = $item;    
        }
        
        $subscription->items = json_encode($descriptions);
        
        $subscription->save();
        
                return redirect()->route('admin.subscription.index')->with('success', 'Subscription added successfully');

    }


    public function edit($id)
    {
        
        $data = Subscription::where('id',decrypt($id))->first();
        $items = json_decode($data->items, true);
        $allPlans = Subscription::orderBy('display_order', 'asc')->get();
        return view('admin.subscription.edit',compact('data','items','allPlans'));
    }

    public function destroy($id)
    {
        Subscription::where('id',decrypt($id))->delete();
        return redirect()->route('admin.subscription.index')->with('success','Subscription deleted successfully.');
    }
}
