<?php

// app/Services/ConstantContactService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use DB;

class ConstantContactService
{
     private $apiKey;
    private $clientSecret;
    private $refreshToken;
    private $listId;

    public function __construct()
    {
        $this->apiKey = env('CONSTANT_CONTACT_API_KEY');
        $this->clientSecret = env('CONSTANT_CONTACT_CLIENT_SECRET');
        $this->refreshToken = env('CONSTANT_CONTACT_REFRESH_TOKEN');
        $this->listId = env('CONSTANT_CONTACT_LIST_ID');
    }

    // Get or refresh access token
    public function getAccessToken()
    {
        if (cache()->has('cc_access_token')) {
            return cache()->get('cc_access_token');
        }

        $response = Http::asForm()->post('https://idfed.constantcontact.com/as/token.oauth2', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refreshToken,
            'client_id' => $this->apiKey,
            'client_secret' => $this->clientSecret,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $accessToken = $data['access_token'];
            $expiresIn = $data['expires_in'];
            cache()->put('cc_access_token', $accessToken, $expiresIn - 60);
            return $accessToken;
        }

        throw new \Exception('Failed to get Constant Contact Access Token: ' . $response->body());
    }

    // Add subscriber
    public function addSubscriber($email, $firstName = null, $lastName = null)
    {
        $accessToken = $this->getAccessToken();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->post('https://api.cc.email/v3/contacts/sign_up_form', [
            'email_address' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'list_memberships' => [$this->listId]
        ]);

        if ($response->successful()) {
            return true;
        }

        throw new \Exception('Failed to add subscriber: ' . $response->body());
    }

    // Send email blast
    public function sendBlast($subject, $htmlContent)
    {
        $accessToken = $this->getAccessToken();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->post('https://api.cc.email/v3/emails', [
            'email_campaign' => [
                'name' => 'Laravel Eblast - ' . now(),
                'subject' => $subject,
                'html_content' => $htmlContent,
                'list_ids' => [$this->listId]
            ]
        ]);

        if ($response->successful()) {
            return true;
        }

        throw new \Exception('Failed to send email blast: ' . $response->body());
    }

   


}
