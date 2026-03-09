<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AltContactInfo;

class AltContactInfoController extends Controller
{
    public function storeOrUpdate(Request $request)
    {
        $validatedData = $request->validate([
           // 'user_id' => 'required|exists:users,id',
            'seasonal' => 'nullable|string',
            'address' => 'nullable|string',
            'address2' => 'nullable|string',
            'phone' => 'nullable|string',
            'intl_phone' => 'nullable|string',
            'city' => 'nullable|string',
            'preferred' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'email' => 'nullable|email',
            'from_year' => 'nullable|string',
            'to_year' => 'nullable|string',
            'from_day_month' => 'nullable|string',
            'to_day_month' => 'nullable|string',
        ]);

        // Update if exists, otherwise create new 
		$userId = auth()->id();
        $altContactInfo = AltContactInfo::updateOrCreate(
            ['user_id' => $userId],
           array_merge($validatedData, ['user_id' => $userId])
        );

        return response()->json([
            'status' => 'success',
            'data' => $altContactInfo,
            'message' => 'Alternative Contact Info saved successfully.'
        ]);
    }
}
