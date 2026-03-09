<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    public function create()
    {
     
        return view('admin.permissions.create');
    }

     public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'parent_name' => 'required|string',
        ]);

        Permission::create([
        'name'        => $request->name,
        'parent_name' => $request->parent_name,
    ]);

        return redirect()->back()->with('success', 'Permission created successfully!');
    }
}
