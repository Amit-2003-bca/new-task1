<?php

namespace App\Http\Controllers\Admin\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:admin', ['except' => ['logout']]);
    }

    public function showLoginForm(Request $request)
    {
        if (auth()->check()) {
            return redirect()->route('admin.dashboard');
        } else {
            return view('admin.auth.login');
        }
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $credentials = [
        'email' => $request->email,
        'password' => $request->password,
        'status' => 'unblock' // ✅ Only allow if status is 'unblock'
    ];

     if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
        return redirect()->route('admin.dashboard');
    }

        // if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
        //     return redirect()->route('admin.dashboard');
        // }

        return redirect()->back()->withInput($request->only('email', 'remember'))->withErrors([
            'password' => [            'These credentials don\'t match our word'
            ]
        ]);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
