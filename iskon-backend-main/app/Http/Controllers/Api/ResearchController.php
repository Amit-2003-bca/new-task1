<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Research;

class ResearchController extends Controller
{
    public function apiData(){
        $research = Research::where('status', '0')
        ->orderBy('title', 'asc')
        ->get();
        return response()->json([
            'success' => true,
            'data' => $research
        ]);
    }
}
