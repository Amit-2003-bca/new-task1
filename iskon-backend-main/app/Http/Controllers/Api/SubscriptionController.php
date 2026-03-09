<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Subscription;

class SubscriptionController extends Controller
{
    public function getSubscriptionPlan_old(){
        $data = Subscription::orderBy('id','DESC')->get();
        return response()->json(['data' => $data]);
    }

    public function getSubscriptionPlan()
{
    // $data = Subscription::where('status',1)->orderBy('id','DESC')->get();
    $data = Subscription::where('status',1)->orderBy('display_order','asc')->get();

    // Loop through each subscription plan and decode the `items`
    foreach ($data as $plan) {
        $plan->items = json_decode($plan->items); // decode as array or object
    }

    return response()->json(['data' => $data]);
}
}
