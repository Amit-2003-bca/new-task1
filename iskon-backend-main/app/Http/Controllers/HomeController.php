<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
	
	public function terms()
{
    return view('terms');
}

// For user dropdown
public function ajaxUsers(Request $request)
{
    $search = $request->input('q');
    $users = User::query()
        ->when($search, fn($q) =>
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
        )
        ->select('id', DB::raw("CONCAT(first_name, ' ', last_name) AS text"))
        ->limit(20)
        ->get();

    return response()->json(['results' => $users]);
}

// For product dropdown
public function ajaxProducts(Request $request)
{
    $search = $request->input('q');
    $products = Product::query()
        ->when($search, fn($q) =>
            $q->where('title', 'like', "%{$search}%")
        )
        ->select('id', 'title as text')
        ->limit(20)
        ->get();

    return response()->json(['results' => $products]);
}


}
