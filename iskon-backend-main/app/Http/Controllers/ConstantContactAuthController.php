<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ConstantContactAuthService;
use App\Models\Token;
class ConstantContactAuthController extends Controller
{
    public function refresh(ConstantContactAuthService $authService)
    {
        $token = $authService->refreshAccessToken();

        if ($token) {
            return response()->json([
                "success" => true,
                "new_access_token" => $token
            ]);
        }

        return response()->json([
            "success" => false,
            "message" => "Failed to refresh token"
        ], 400);
    }
}
