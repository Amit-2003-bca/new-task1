<?php

namespace App\Http\Controllers\Api;

use Hash;
use JWTAuth;
use App\Mail\Forgot;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use App\Mail\PasswordResetSuccessMail;


class LoginController extends Controller
{

    public function login_old(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:6',
            'email' => 'required|email'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse($validator->messages());
        }
        if (!$token = auth()->attempt($validator->validated())) {
            return $this->errorResponse('Wrong Email!');
        }
        if ($request->user_type) {
            $user = User::where('email', $request->email)->where('user_type', $request->user_type)->first();
        } else {
            $user = User::where('email', $request->email)->first();
        }

        if ($user) {
            if (Hash::check($request->password, $user->password)) {

                $tokken = $this->createNewToken($token);
                $dataArray['access_token'] = $tokken->original['access_token'];
                $dataArray['token_type'] = $tokken->original['token_type'];
                $dataArray['user_info'] = $user;

                return $this->successResponse($dataArray, "User Login Successfully.");
            } else {
                return $this->errorResponse("Wrong Password!");
            }
        } else {
            return $this->errorResponse("Email Not Found.");
        }
    }

    public function login(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        if (!$token = auth()->attempt($validator->validated())) {
            return $this->errorResponse('Invalid username or password');
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid username or password'
            ], 401);
        }

         // ✅ BLOCKED USER CHECK
        if ($user->status === 'block' || $user->status === 0) {
            return response()->json([
                'message' => 'Your account is blocked. Please contact support.'
            ], 403);
        }

        $user->last_login_at = now();
        if (is_null($user->no_of_login)) {
            $user->no_of_login = 0;
            $user->save(); // Pehle 0 save karo DB me
        }
        $user->increment('no_of_login');
       
        // $user->last_updated_at = now(); // optional, depending on if you treat login as update
        // $user->last_updated_by = $user->first_name.' '.$user->last_name ;
        $user->save();

         // ✅ Auth attempt after validation and block check
        if (!$token = auth()->attempt($validator->validated())) {
            return response()->json([
                'message' => 'Invalid username or password'
            ], 401);
        }

        $tokken = $this->createNewToken($token);

        $dataArray['access_token'] = $tokken->original['access_token'];
        $dataArray['token_type'] = $tokken->original['token_type'];
        $dataArray['user_info'] = $user;

        return response()->json([
            'message' => 'Login successful',
            'user' => $dataArray
        ]);
    } catch (\Throwable $e) {
        // Log the error for debugging
        Log::error('Login Error: ' . $e->getMessage());

        return response()->json([
            'message' => 'Something went wrong. Please try again later.',
            'error' => $e->getMessage() // remove this in production
        ], 500);
    }
}

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return $this->successResponse((object) [], "User successfully signed out");

    }
    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->createNewToken(auth()->refresh());
    }
    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function userProfile()
    {
        return $this->successResponse(auth()->user(), "User Details");
    }
    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createNewToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => auth()->user()
        ]);
    }

    public function resetPassword2(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'min:7', 'confirmed'],
            'password_confirmation' => ['required', 'min:7'],
            'code' => ['required'],
        ]);
        if ($validator->fails()) {
            return $this->errorResponse('Password Not Matched.');
        }

        if ($request->code) {
            $user = User::where('reset_code', $request->code)->first();
            if ($user) {

                $user->password = Hash::make($request->password);
                $user->reset_code = NULL;
                if ($user->save()) {
                    $field[0]['id'] = $user->bigcommerce_customer_id;
                    $field[0]['authentication']['force_password_reset'] = false;
                    $field[0]['authentication']['new_password'] = $request->password;

                    $dataa = json_encode($field);

                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/customers",
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "PUT",
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_POSTFIELDS => $dataa,
                        CURLOPT_HTTPHEADER => [
                            "Content-Type: application/json",
                            "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    curl_close($curl);

                    return $this->successResponse((object) [], "Password has been successfully changed.");
                }
            } else {
                return $this->errorResponse('User Not Found.');
            }
        } else {
            return $this->errorResponse('Code Not Found.');
        }
    }

    public function forgotPassword(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'email',
            ],
        ]);
        if ($validator->fails()) {
            return $this->errorResponse('Wrong Email!');
        }
        $user = User::where('email', $request->email)->first();
        
        if ($user) {
            $random_string = Str::random(10);
            $user->reset_code = $random_string;
            if ($user->save()) {
                try {
                    Mail::to($user->email)->send(new Forgot($user->reset_code));
                } catch (\Exception $e) {

                }
            }
            return $this->successResponse((object) [], "Reset Password Link  has been Sent to the Email.");

        } else {
            return $this->errorResponse((object) [], "Email Not Found.");
        }
    }

    public function sendResetLinkEmail(Request $request)
    {
        
      
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Reset link sent to your email.']);
        }

        return response()->json(['message' => 'Unable to send reset link.'], 400);
    }

    // Reset password
    public function resetPassword(Request $request)

    {
       
                try {
                $request->validate([
                    'token' => 'required',
                    'email' => 'required|email',
                    'password' => 'required|confirmed|min:6',
                    // 'username' => 'nullable|string|max:255|unique:users,username'
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                // Custom response if validation fails
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }
                $user = null;
                $status = Password::reset(
                    $request->only('email', 'password', 'password_confirmation', 'token'),
                    function ($u, $password) use ($request, &$user) {
                        $u->forceFill([
                            'password' => Hash::make($password),
                            'remember_token' => Str::random(60),
                        ])->save();

                        if ($request->filled('username')) {
                            $u->username = $request->username;
                            $u->save();
                        }

                        event(new PasswordReset($u));
                        $user = $u;
                    }
                );

                if ($status === Password::PASSWORD_RESET) {
                    Mail::to($request->email)->send(new PasswordResetSuccessMail($user));
                    return response()->json(['message' => 'Password has been reset.']);
                }

                return response()->json(['message' => __($status)], 400);
    }


    public function profileUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|max:255',
            'last_name' => 'nullable|max:255',
            'mobile_number' => 'nullable|max:255',
            'prefix' => 'nullable|max:255',
            'preferred_name' => 'nullable|max:255',
            'middle' => 'nullable|max:255',
            'maiden_name' => 'nullable|max:255',
            'use_maiden' => 'nullable|max:255',
            'suffix' => 'nullable|max:255',
            'dob' => 'nullable|max:255',
            'address2' => 'nullable',
            'postal_code' => 'nullable|max:255',
            'cell_phone' => 'nullable|max:255',
            'int_phone' => 'nullable|max:255',
            'preferred' => 'nullable|max:255',
            'website' => 'nullable|max:255',
            'company' => 'nullable|max:255',
            'address' => 'nullable',
            'city' => 'nullable|max:255',
            'country' => 'nullable|max:255',
            'dobMonth' => 'nullable|max:255',
            'dobYear' => 'nullable|max:255',
            'email' => 'nullable|email'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse($validator->messages());
        }
        $user = User::where('id', $request->user()->id)->first();
        if ($user) {
            if ($request->current_password) {
                $validator = Validator::make($request->all(), [
                    'current_password' => ['required', 'min:7'],
                    'password' => ['required', 'min:7', 'confirmed'],
                    'password_confirmation' => ['required', 'min:7'],

                ]);
                if ($validator->fails()) {
                    return $this->errorResponse($validator->messages());
                }
                if (Hash::check($request->current_password, $user->password)) {
                    //password change
                    $field[0]['id'] = $user->bigcommerce_customer_id;
                    $field[0]['authentication']['force_password_reset'] = false;
                    $field[0]['authentication']['new_password'] = $request->password;
                    $user->password = Hash::make($request->password);
                } else {
                    return $this->errorResponse("Invalid Old Password");
                }
            }
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->prefix = $request->prefix;
            $user->preferred_name = $request->preferred_name;
            $user->middle = $request->middle;
            $user->maiden_name = $request->maiden_name;
            $user->use_maiden = $request->use_maiden;
            $user->suffix = $request->suffix;
            $user->dob = $request->dob;
            $user->address2 = $request->address2;
            $user->postal_code = $request->postal_code;
            $user->cell_phone = $request->cell_phone;
            $user->int_phone = $request->int_phone;
            $user->website = $request->website;
            $user->company = $request->company;
            $user->address = $request->address;
            $user->state = $request->state;
            $user->city = $request->city;
            $user->country = $request->country;
            $user->dobMonth = $request->dobMonth;
            $user->dobYear = $request->dobYear;
            $user->mobile_number = $request->mobile_number;

            $user->last_updated_at = now();
            $user->last_updated_by = $user->first_name.' '.$user->last_name ;
            if ($request->has('profile_image')) {
                $user->avatar = imageUpload($request->file('profile_image'), 'backend/admin/images/users/avatar');
            }
            if ($user->save()) {


                $field[0]['id'] = $user->bigcommerce_customer_id;
                $field[0]['first_name'] = $request->name;
                $field[0]['last_name'] = $request->last_name;

                $dataa = json_encode($field);

                $curl = curl_init();

                curl_setopt_array($curl, [
                    CURLOPT_URL => "https://api.bigcommerce.com/stores/suzeuussqe/v3/customers",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "PUT",
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_POSTFIELDS => $dataa,
                    CURLOPT_HTTPHEADER => [
                        "Content-Type: application/json",
                        "X-Auth-Token: b4rd5x5aimj4zwv6arra5bdle8qoi8w"
                    ],
                ]);

                $response = curl_exec($curl);
                $err = curl_error($curl);

                curl_close($curl);
                return $this->successResponse($user, "User Information Updated Successfully");
            } else {
                return $this->errorResponse("Error Occurs");
            }

        } else {
            return $this->errorResponse("User Not Found");
        }

    }

    public function showResetForm(Request $request, $token)
    {
        // dd($request->email);
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }
}
