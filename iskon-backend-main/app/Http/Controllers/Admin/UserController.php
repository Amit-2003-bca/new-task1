<?php

namespace App\Http\Controllers\Admin;

use DB;
use App\Models\Admin\Admin;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\UserMembership;
use App\Models\Admin\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:user-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:user-create', ['only' => ['store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
        $this->middleware('permission:user-status-change', ['only' => ['status']]);

        // Custome
        $this->middleware('permission:member-user-view', ['only' => ['getUser']]);

        
    }

    public function index(Request $request)
    {
        $search_key = $request->search_key;
        $search_status = $request->search_status;

        $users = Admin::where('id', '!=', 1)->orderBy('id', 'desc');

        if ($search_status == 'block' || $search_status == 'unblock') {
            $users = $users->where('status', $search_status);
        }

        if ($search_key) {
            $users = $users->where(function ($query) use ($search_key) {
                $query->where('name', 'like', '%' . $search_key . '%')
                    ->orWhere('email', 'like', '%' . $search_key . '%')
                    ->orWhere('phone', 'like', '%' . $search_key . '%');
            });
        }

        $users = $users->paginate(10);

        if ($request->ajax()) {
            return view('admin.user.table', compact('users', 'search_key', 'search_status'));
        }

        return view('admin.user.index', compact('users', 'search_key', 'search_status'), ['page_title' => 'Admin List']);
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
        return view('admin.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:admins,email',
            // 'phone' => 'nullable|min:9|max:12',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);
        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        $user = Admin::create($input);
        $user->assignRole($request->input('roles'));

        return redirect()->route('admin.users.index')->with('success', 'Admin Added Successfully!');
    }

    public function show($id)
    {
        $user = Admin::find($id);

        return view('admin.user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = Admin::find($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('admin.user.edit', compact('user', 'roles', 'userRole'));
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'password' => 'same:confirm-password',
            // 'phone' => 'required|min:9|max:12',
            'roles' => 'required'
        ]);

        $input = $request->all();
        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = Arr::except($input, array('password'));
        }
        $user = Admin::find($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id', $id)->delete();
        $user->assignRole($request->input('roles'));

        return redirect()->route('admin.users.index')->with('success', 'Admin Updated Successfully!');
    }

    public function destroy($id)
    {
        Admin::where('id', $id)->delete();
        return back()->with('success', 'Admin Deleted Successfully!');
    }

    public function status($id, $status)
    {
        $user = Admin::find($id);
        $user->status = $status;
        $user->save();

        if ($status == 'block') {
            return back()->with('error', 'Admin Blocked Successfully!');
        } else {
            return back()->with('success', 'Admin Unblocked Successfully!');
        }
    }

    public function changePassword(Request $request, $id)
    {
        return $request->all();
    }
	
	public function getUser(Request $request)
{
  
    $query = UserMembership::with(['plan', 'user.parentUser','user','paymentHistories']);
   
    $today = \Carbon\Carbon::today();

    if ($request->filled('joining_date_from')) {
    try {
        
        $from = \Carbon\Carbon::createFromFormat('m-d-Y', $request->joining_date_from)->startOfDay();
       $query->where(function ($q) use ($from) {
            $q->whereDate('joining_date', '>=', $from)
              ->orWhere(function ($sub) use ($from) {
                  $sub->whereNull('joining_date')
                      ->whereDate('created_at', '>=', $from);
              });
        });
    } catch (\Exception $e) {
        dd("Invalid From Date Format: " . $request->joining_date_from);
    }
}

if ($request->filled('joining_date_to')) {
    try {
        $to = \Carbon\Carbon::createFromFormat('m-d-Y', $request->joining_date_to)->endOfDay();
       $query->where(function ($q) use ($to) {
            $q->whereDate('joining_date', '<=', $to)
              ->orWhere(function ($sub) use ($to) {
                  $sub->whereNull('joining_date')
                      ->whereDate('created_at', '<=', $to);
              });
        });
    } catch (\Exception $e) {
        dd("Invalid To Date Format: " . $request->joining_date_to);
    }
}

    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('user', function ($q) use ($search) {
                $q->where('last_name', 'like', "%{$search}%")
                // ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
                // ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
            });
    }

    if ($request->filled('buisness_name')) {
    $query->whereHas('user', function ($q) use ($request) {
        $q->where('company', 'like', "%{$request->buisness_name}%");
    });
}

    // Filter by member number
    if ($request->filled('membership_number')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('membership_number', $request->membership_number);
        });
    }

    // Filter by user name
   if ($request->filled('member_type')) {
    if ($request->member_type === 'parent') {
        // Those users who have NO parent (means they purchased on their own)
        $query->whereHas('user', function ($q) {
            $q->where('type','=','Purchased');
        });
    } elseif ($request->member_type === 'child') {
        // Those users who have a parent (referred by someone)
        $query->whereHas('user', function ($q) {
            $q->where('type','=','Reference');
        });
    }
}

    // Filter by plan
    if ($request->filled('plan')) {
        $query->where('membership_plan_id', $request->plan);
    }

    // Filter by status
    if ($request->filled('status')) {
        $status = $request->status;

        $query->where(function ($q) use ($status, $today ,$request) {
            // if ($status === 'active') {
            //     // All Active (including grace)
            //     $q->where(function ($sub) use ($today) {
            //         $sub->whereDate('end_date', '>', $today)
            //             ->orWhere(function ($grace) use ($today) {
            //                 $grace->whereDate('end_date', '<=', $today)
            //                       ->whereDate('grace_end_date', '>=', $today);
            //             });
            //     });
            // }
             if ($status === 'active') {
    $q->where(function ($sub) use ($today) {

        // ✅ Lifetime plan always active
        $sub->where(function ($life) {
            $life->where('membership_plan_id', 15)
                 ->whereNull('end_date');
        })

        // ✅ Normal active + grace
        ->orWhere(function ($normal) use ($today) {
            $normal->whereDate('end_date', '>', $today)
                   ->orWhere(function ($grace) use ($today) {
                       $grace->whereDate('end_date', '<=', $today)
                             ->whereDate('grace_end_date', '>=', $today);
                   });
        });

    });
}
 elseif ($status === 'renewal_due') {
                // Only Grace Period users
                $q->whereDate('end_date', '<=', $today)
                  ->whereDate('grace_end_date', '>=', $today);
            } elseif ($status === 'past_due') {
                // Grace Period expired
                $q->whereDate('grace_end_date', '<', $today)
                ->whereDate('grace_end_date', '>=', $today->copy()->subDays(60));
             }
            // elseif ($status === 'current') {
            //     // Current: only end_date > today
            //     $q->whereDate('end_date', '>', $today);
            // }
            elseif ($status === 'current') {
    $q->where(function ($sub) use ($today) {

        // ✅ Lifetime plan always current
        $sub->where(function ($life) {
            $life->where('membership_plan_id', 15)
                 ->whereNull('end_date');
        })

        // ✅ Normal current
        ->orWhere(function ($normal) use ($today) {
            $normal->whereDate('end_date', '>', $today);
        });

    });
}
elseif ($status === 'expired_1y') {
            // Expired but less than 1 year ago
            $q->whereDate('grace_end_date', '<', $today)
              ->whereDate('grace_end_date', '>=', $today->copy()->subYear());
        } elseif ($status === 'expired_gt_1y') {
            // Expired more than 1 year ago
            $q->whereDate('grace_end_date', '<', $today->copy()->subYear());
        }elseif ($status === 'new_pre_month') {
            $prevMonthStart = now()->subMonthNoOverflow()->startOfMonth();
            $prevMonthEnd = now()->subMonthNoOverflow()->endOfMonth();
            $q->whereBetween('joining_date', [$prevMonthStart, $prevMonthEnd]);
        } elseif ($status === 'new_number_days') {
            $days = $request->input('days', 7); // default = last 7 days
            $fromDate = $today->copy()->subDays($days);
            $q->whereDate('joining_date', '>=', $fromDate);
        }elseif ($status === 'renewed_pre_month') {
    // Previous Calendar Month
            $prevMonthStart = now()->subMonthNoOverflow()->startOfMonth();
            $prevMonthEnd = now()->subMonthNoOverflow()->endOfMonth();
            $q->whereBetween('renewal_date', [$prevMonthStart, $prevMonthEnd]);
        } elseif ($status === 'renewed_number_days') {
            // Renewed within last N days
            $days = $request->input('days', 7); // default 7 days
            $fromDate = $today->copy()->subDays($days);
           
            $q->whereDate('renewal_date', '>=', $fromDate);
        }elseif ($status === 'renewed_selected_date') {
            if ($request->filled('selected_date')) {
                try {
                    $selectedDate = \Carbon\Carbon::createFromFormat('m/d/y', $request->selected_date)->startOfDay();
                    $q->whereDate('renewal_date', '>=', $selectedDate);
                } catch (\Exception $e) {
                    // handle invalid date format
                }
            }

        }
        elseif ($status === 'expiring_in_30_days') {
             $startDate = $today;
             $endDate = $today->copy()->addDays(30);
            $q->whereBetween('end_date', [$startDate, $endDate]);
}

elseif ($status === 'expiring_in_7_days') {
    $startDate = $today;
             $endDate = $today->copy()->addDays(7);
             $q->whereBetween('end_date', [$startDate, $endDate]);
    // $targetDate = $today->copy()->addDays(7);
    // $q->whereDate('end_date', '=', $targetDate);
}
        elseif ($status === 'all_records') {
    // No condition, all records included (do nothing)
    } elseif ($status === 'birthday_month') {
    $monthWithZero = now()->format('m');   // e.g. '07'
    $monthWithoutZero = ltrim($monthWithZero, '0'); // '7'

    $q->whereHas('user', function ($subQuery) use ($monthWithZero, $monthWithoutZero) {
        $subQuery->where(function ($query) use ($monthWithZero, $monthWithoutZero) {
            $query->where('dobMonth', $monthWithZero)
                  ->orWhere('dobMonth', $monthWithoutZero);
        });
    });
}
         elseif ($status === 'selected_date') {
            if ($request->filled('selected_date')) {
                $selectedDate = \Carbon\Carbon::parse($request->selected_date)->startOfDay();
                $q->whereDate('start_date', '>=', $selectedDate);
            }
        }
        });
    }
    $perPage = $request->input('per_page', 10);
    $data = $query->orderByDesc('updated_at')->paginate($perPage)->appends($request->except('page'));
    
    $plans = Subscription::orderBy('name', 'desc')->get();

    return view('admin.enquiry.customer', compact('data', 'plans','perPage'));
}

	public function getUser_old(Request $request)
{
    dd($request->status);
    $query = UserMembership::with(['plan', 'user.parentUser']);
    
    // Filter by user name
    if ($request->filled('name')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('first_name', 'like', '%' . $request->name . '%')
              ->orWhere('last_name', 'like', '%' . $request->name . '%');
        });
    }

    // Filter by email
    if ($request->filled('email')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('email', 'like', '%' . $request->email . '%');
        });
    }

    // Filter by membership plan
    if ($request->filled('plan')) {
        $query->where('membership_plan_id', $request->plan);
    }

    // Filter by status
    if ($request->filled('status')) {
        $today = \Carbon\Carbon::today();

        $query->where(function ($q) use ($request, $today) {
            if ($request->status === 'active') {
                $q->whereDate('end_date', '>', $today);
            } elseif ($request->status === 'renewal_due') {
                $q->whereDate('end_date', '<=', $today)
                  ->whereDate('grace_end_date', '>=', $today);
            } elseif ($request->status === 'past_due') {
                 $q->whereDate('grace_end_date', '<', $today)
                ->whereDate('grace_end_date', '>=', $today->copy()->subDays(60));
            }
            // If 'all', no filtering needed
        });
    }

    // Get results
    $data = $query->latest()->get();
   
    $plans = Subscription::all(); // for plan dropdown

    return view('admin.enquiry.customer', compact('data', 'plans'));
}
	
public function getUser3(Request $request)
{
	
    $query = UserMembership::with(['plan', 'user.parentUser']);

    if ($request->filled('name')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('first_name', 'like', '%' . $request->name . '%')
              ->orWhere('last_name', 'like', '%' . $request->name . '%');
        });
    }

    if ($request->filled('email')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('email', 'like', '%' . $request->email . '%');
        });
    }

    if ($request->filled('plan')) {
        $query->where('membership_plan_id', $request->plan);
    }

    if ($request->filled('status')) {
		
        $query->where(function ($q) use ($request) {
			$today = \Carbon\Carbon::now()->format('d-m-Y'); 
			//dd($today);
			   if ($request->status == 'active') {
					$q->whereRaw("STR_TO_DATE(end_date, '%d-%m-%Y') > STR_TO_DATE(?, '%d-%m-%Y')", [$today]);
				} elseif ($request->status == 'expired') {
					$q->whereRaw("STR_TO_DATE(end_date, '%d-%m-%Y') <= STR_TO_DATE(?, '%d-%m-%Y')", [$today]);
				}
        });
    }

    $data = $query->latest()->get();
    $plans = Subscription::all(); // Adjust model name if needed
	//dd($data);
    return view('admin.enquiry.customer', compact('data', 'plans'));
}

    public function getUser2()
    {
        
        // $data = User::all();
        $data = UserMembership::with(['plan','user']) // yaha relationship ka use ho raha hai
        ->get();
              
        return view('admin.enquiry.customer',compact('data'));
    }
	
	public function usersEdit($id)
{
    $user = User::findOrFail($id);
    return response()->json($user); // if using modal
    // return view('admin.users.edit', compact('user')); // if using new page
}
	
	
	public function usersUpdate(Request $request, $id)
{
    $authName = auth()->user()->name;
    $user = User::findOrFail($id);
    $adminName = auth('admin')->user()->name;
    $request->validate([
        'prefix'         => 'nullable|string|max:191',
        'preferred_name' => 'nullable|string|max:191',
        'middle'         => 'nullable|string|max:191',
        'maiden_name'    => 'nullable|string|max:191',
        'use_maiden'     => 'nullable|string|max:191',
        'suffix'         => 'nullable|string|max:191',
        'address'        => 'nullable|string|max:191',
        'address2'       => 'nullable|string|max:191',
        'postal_code'    => 'nullable|string|max:191',
        'cell_phone'     => 'nullable|string|max:191',
        'int_phone'      => 'nullable|string|max:191',
        'avatar'         => 'nullable|string|max:191',
        'website'        => 'nullable|string|max:191',
        'preferred'      => 'nullable|string|max:191',
        'company'        => 'nullable|string|max:191',
        'first_name'     => 'nullable|string|max:191',
        'last_name'      => 'nullable|string|max:191',
        'state'          => 'nullable|string|max:191',
        'city'           => 'nullable|string|max:191',
        'email' => 'nullable|string|email|unique:users,email,' . $id,
        'username'       => 'nullable|string|unique:users,username,' . $id,
      //  'password'       => 'nullable|string|min:6|confirmed',
        'mobile_number'  => 'nullable|string',
        'dob'            => 'nullable|string',
        'dobMonth'       => 'nullable|string',
        'dobYear'        => 'nullable|string',
    ]);

    $oldEmail = $user->email;
	$data = $request->all();
    $data['last_login_at'] = now();
    $data['last_updated_at'] = now();
    $data['last_updated_by'] = $adminName;
    $data['last_update'] = $authName;
    $user->update($data);
     if ($oldEmail !== $user->email && $user->email) {
        Mail::send('emails.email-updated', ['user' => $user], function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Your Email Address Has Been Updated');
        });
    }

   return response()->json(['success' => true, 'message' => 'User updated successfully.']);
}


public function updatePassword(Request $request, $id)
{
    $authName = auth()->user()->name;
    $request->validate([
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
            'regex:/^(?=.*[!@#$%^&*()_+{}\[\]:;\'<>,.?\/~`|\-]).{8,}$/',
            'regex:/^[A-Z]/'
        ],
    ],[
        'password.regex' => 'Password must start with a capital letter, include a special character, and be at least 8 characters long.',
    ]);

    $user = User::findOrFail($id);
    $user->password = Hash::make($request->password);
    $user->last_update_password = $authName;
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Password updated successfully!'
    ]);
}


public function memberUserDestroy($id){
    try {
        $user = UserMembership::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Member User deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to delete. ' . $e->getMessage());
    }
	

}


public function getNote($id)
{
    $user = User::findOrFail($id);
    return response()->json([
        'admin_notes' => $user->admin_notes
    ]);
}

public function saveNote(Request $request)
{
    $userAuth = auth()->user();
    $request->validate([
        'id' => 'required|exists:users,id',
        'admin_notes' => 'nullable|string'
    ]);

    $membership = User::findOrFail($request->id);
    $membership->admin_notes = $request->admin_notes;
    $membership->last_update_notes = $userAuth->name;
    $membership->save();

    return response()->json(['message' => 'Notes saved successfully']);
}

public function updateRenewalDate(Request $request)
{
    try {
        $userAuth = auth()->user();
        $membership = UserMembership::findOrFail($request->id);
        $renewDate =  Carbon::createFromFormat('m-d-Y', $request->renewal_date)->format('Y-m-d');
        // dd($renewDate);
        $membership->renewal_date = $renewDate;
        $membership->last_update_renewal_date = $userAuth->name;
        $membership->save();

        return response()->json([
            'status' => true,
            'message' => 'Renewal Date updated successfully.'
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Membership not found.'
        ], 404);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong. Please try again.',
            'error'   => $e->getMessage() 
        ], 500);
    }
}

public function updateDeceased(Request $request)
{
    try {
        $userAuth = auth()->user();
        $membership = UserMembership::findOrFail($request->id);
        $membership->is_deceased = $request->is_deceased;
        $membership->last_update_renewal_date = $userAuth->name;
        $membership->save();

        return response()->json([
            'status' => true,
            'message' => 'Deceased updated successfully.'
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Membership not found.'
        ], 404);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong. Please try again.',
            'error'   => $e->getMessage() 
        ], 500);
    }
}
}
