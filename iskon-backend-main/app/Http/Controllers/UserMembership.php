<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Subscription;

class UserMembership extends Controller
{
    public function getPlanDetails(Request $request ,$id)
{
    // Fetch the product based on its ID
    $plan = Subscription::select('mrp','price','monthly_price') // Select required fields
        ->where('id', $id)
        ->first();
    // dd($request->user_id);
    return response()->json($plan);
}
}
