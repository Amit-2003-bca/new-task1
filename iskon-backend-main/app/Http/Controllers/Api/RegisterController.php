<?php

namespace App\Http\Controllers\Api;

use Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail; // ✅ Add this line
use App\Mail\WelcomeUserMail;    

class RegisterController extends Controller
{


    public function register(Request $request)
    {
        // dd($request->all());
        try {
        $validator = Validator::make($request->all(), [
            
            
            'full_name' => 'nullable|string|max:191',
            'mobile_number' => 'nullable|string',
            'email' => 'nullable|email|unique:users,email',
            // 'username' => 'nullable|string|unique:users,username',
            'password' => 'nullable|string|min:6|confirmed',
        ]);
    
        if ($validator->fails()) {
            return $this->errorResponse($validator->messages());
        }

        // Check if email already exists
        if (!empty($request->email) && User::where('email', $request->email)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Email should be different. This email already exists.'
            ], 409);
        }
    
        // Create user instance
        $user = new User();
       
        $user->full_name = $request->full_name;
        $user->mobile_number = $request->mobile_number;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();
    	//  if (!empty($user->email)) {
        //         Mail::to($user->email)->send(new WelcomeUserMail($user));
        //     }
        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred during registration',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    


    public function register2604(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'password' => 'min:8',
            'email' => 'required|email|max:255|unique:users'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse($validator->messages());
        }

        $user = new User;
        $user->name = $request->name;
        $user->last_name = $request->last_name;
        if ($request->mobile_number) {
            $user->mobile_number = $request->mobile_number;
        }
        $user->email = $request->email;
        $user->user_type = 'user';
        $user->password = Hash::make($request->password);


        $field[0]['first_name'] = $request->name;
        $field[0]['email'] = $request->email;
        $field[0]['last_name'] = $request->last_name;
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
            CURLOPT_CUSTOMREQUEST => "POST",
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

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            $result = json_decode($response, true);
            // return $result;
        }
        $user->bigcommerce_customer_id = $result['data'][0]['id'];
        if ($result['data'][0]['id']) {
            $user->save();
        } else {
            return $this->errorResponse("Error Found");
        }

        return $this->successResponse($user, "User Registration Successfully");
    }

}
