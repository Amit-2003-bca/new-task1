<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leader;

class LeadershipController extends Controller
{
    public function index()
    {
        $leaders = Leader::where('status', 0)
            ->orderBy('position_order')
            ->get([
                'id',
                'name',
                'designation',
                'biography',
                'profile_image'
            ]);

        return response()->json([
            'status' => true,
            'data' => $leaders
        ]);
    }
}
