<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ConstantContactAuthService
{
    protected $tokenFile = 'cc_tokens.json';

    // ✅ Refresh token se naya access_token lena
    public function refreshAccessToken()
    {
        $response = Http::asForm()->post("https://idfed.constantcontact.com/as/token.oauth2", [
            "grant_type" => "refresh_token",
            "refresh_token" => env('CONSTANT_CONTACT_REFRESH_TOKEN'),
            "client_id" => env('CONSTANT_CONTACT_API_KEY'),
            "client_secret" => env('CONSTANT_CONTACT_SECRET'),
        ]);

        $data = $response->json();

        if (isset($data['access_token'])) {
            // naya token storage me save kar do
            Storage::disk('local')->put($this->tokenFile, json_encode($data));

            return $data['access_token'];
        }

        return null;
    }

    // ✅ Hamesha latest access_token lena
    public function getAccessToken()
    {
        if (Storage::disk('local')->exists($this->tokenFile)) {
            $tokens = json_decode(Storage::disk('local')->get($this->tokenFile), true);
            return $tokens['access_token'] ?? env('CONSTANT_CONTACT_ACCESS_TOKEN');
        }

        return env('CONSTANT_CONTACT_ACCESS_TOKEN');
    }
}