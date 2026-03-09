<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class ConstantContactHelper
{
     public static function getTemplates()
    {
    //   dd(env('CONSTANT_CONTACT_BASE_URL','https://api.cc.email/v3/').'email_marketing/campaigns');
        $response = Http::withToken(env('CONSTANT_CONTACT_ACCESS_TOKEN','eyJraWQiOiJ4QnVFVHFPUUdhWkpfcXR5ZlVsNTFzb3NXbDlYdVBWenhydF9lUHlSd1I0IiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULk93SVpmX1ZNb3I3WUVhRDJQRkRqdmdKdkhONjJmODJZM3V4cTBZWnktaVUub2FyMXZhc21rdDByM2R5dDQwaDciLCJpc3MiOiJodHRwczovL2lkZW50aXR5LmNvbnN0YW50Y29udGFjdC5jb20vb2F1dGgyL2F1czFsbTNyeTltRjd4MkphMGg4IiwiYXVkIjoiaHR0cHM6Ly9hcGkuY2MuZW1haWwvdjMiLCJpYXQiOjE3NTU5NDM1NTAsImV4cCI6MTc1NjAyOTk1MCwiY2lkIjoiNTRkZmJhMmEtYjU1ZS00OGY4LWJhZDEtYWEyNTY3NTc4OTg3IiwidWlkIjoiMDB1MjNsMWluOXJVQkRXcXowaDgiLCJzY3AiOlsib2ZmbGluZV9hY2Nlc3MiLCJjYW1wYWlnbl9kYXRhIiwiY29udGFjdF9kYXRhIl0sImF1dGhfdGltZSI6MTc1NTkzMTM3NSwic3ViIjoicGFua2FqLmt1c2hlbGRpZ2lAZ21haWwuY29tIiwicGxhdGZvcm1fdXNlcl9pZCI6IjBhMDc4NjJhLWQzMDItNDU4Mi04NTJhLTJhMTcxMzBlMWI0YSJ9.BsqLT89h_iMs0tnFcurN98JciGcfb5YxyQY8ETvxLv2elXEPLFNEKycdpXbvmcsuI73u5bRf9qSHwChC5ZXgHG7nklQttD4Bd2x7AJcIT6l7bCQpE1ye3Pg74zi3Xb0Q_UCWlFQRCTzAkFDvDuHrDCkdDB18CUgTvLadZ5wJxIIMHlcZyGVuPRP9YDjnsFr4dkAA7j9ZMmnfvtf28xPE3zJcuN_fahYMkzck55vPPHksZ6TklWL5s85o-NXXE-7jGIoc1x4I6s0ej1EQNFYKGMYtPZmCnsAwhH-YDg2PIvul65pOlfMymfwLOYXZNBwH3FUN3Qjo4wgfqgosPm1cGw'))
                        ->get(env('CONSTANT_CONTACT_BASE_URL','https://api.cc.email/v3/').'email_marketing/templates');
        if ($response->successful()) {
            return $response->json()['templates'] ?? [];
        }
        return [];
    }


     public static function getCampaigns()
    {
      
        $response = Http::withToken(env('CONSTANT_CONTACT_ACCESS_TOKEN','eyJraWQiOiJ4QnVFVHFPUUdhWkpfcXR5ZlVsNTFzb3NXbDlYdVBWenhydF9lUHlSd1I0IiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULk93SVpmX1ZNb3I3WUVhRDJQRkRqdmdKdkhONjJmODJZM3V4cTBZWnktaVUub2FyMXZhc21rdDByM2R5dDQwaDciLCJpc3MiOiJodHRwczovL2lkZW50aXR5LmNvbnN0YW50Y29udGFjdC5jb20vb2F1dGgyL2F1czFsbTNyeTltRjd4MkphMGg4IiwiYXVkIjoiaHR0cHM6Ly9hcGkuY2MuZW1haWwvdjMiLCJpYXQiOjE3NTU5NDM1NTAsImV4cCI6MTc1NjAyOTk1MCwiY2lkIjoiNTRkZmJhMmEtYjU1ZS00OGY4LWJhZDEtYWEyNTY3NTc4OTg3IiwidWlkIjoiMDB1MjNsMWluOXJVQkRXcXowaDgiLCJzY3AiOlsib2ZmbGluZV9hY2Nlc3MiLCJjYW1wYWlnbl9kYXRhIiwiY29udGFjdF9kYXRhIl0sImF1dGhfdGltZSI6MTc1NTkzMTM3NSwic3ViIjoicGFua2FqLmt1c2hlbGRpZ2lAZ21haWwuY29tIiwicGxhdGZvcm1fdXNlcl9pZCI6IjBhMDc4NjJhLWQzMDItNDU4Mi04NTJhLTJhMTcxMzBlMWI0YSJ9.BsqLT89h_iMs0tnFcurN98JciGcfb5YxyQY8ETvxLv2elXEPLFNEKycdpXbvmcsuI73u5bRf9qSHwChC5ZXgHG7nklQttD4Bd2x7AJcIT6l7bCQpE1ye3Pg74zi3Xb0Q_UCWlFQRCTzAkFDvDuHrDCkdDB18CUgTvLadZ5wJxIIMHlcZyGVuPRP9YDjnsFr4dkAA7j9ZMmnfvtf28xPE3zJcuN_fahYMkzck55vPPHksZ6TklWL5s85o-NXXE-7jGIoc1x4I6s0ej1EQNFYKGMYtPZmCnsAwhH-YDg2PIvul65pOlfMymfwLOYXZNBwH3FUN3Qjo4wgfqgosPm1cGw'))
                        ->get(env('CONSTANT_CONTACT_BASE_URL','https://api.cc.email/v3/').'email_marketing/campaigns');
        //   dd($response->status(), $response->body());              
        if ($response->successful()) {
            return $response->json()['campaigns'] ?? [];
        }
        return [];
    }

    public static function sendEmail($template_id, $contact_emails, $subject)
    {
        $body = [
            "email_address" => $contact_emails,
            "subject" => $subject,
            "template_id" => $template_id
        ];

        $response = Http::withToken(env('CONSTANT_CONTACT_ACCESS_TOKEN'))
                        ->post(env('CONSTANT_CONTACT_BASE_URL').'email_marketing/campaigns', $body);

        return $response->successful() ? $response->json() : $response->body();
    }

    public static function isAccessTokenValid()
{
    $response = Http::withToken(env('CONSTANT_CONTACT_ACCESS_TOKEN','eyJraWQiOiJ4QnVFVHFPUUdhWkpfcXR5ZlVsNTFzb3NXbDlYdVBWenhydF9lUHlSd1I0IiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULk93SVpmX1ZNb3I3WUVhRDJQRkRqdmdKdkhONjJmODJZM3V4cTBZWnktaVUub2FyMXZhc21rdDByM2R5dDQwaDciLCJpc3MiOiJodHRwczovL2lkZW50aXR5LmNvbnN0YW50Y29udGFjdC5jb20vb2F1dGgyL2F1czFsbTNyeTltRjd4MkphMGg4IiwiYXVkIjoiaHR0cHM6Ly9hcGkuY2MuZW1haWwvdjMiLCJpYXQiOjE3NTU5NDM1NTAsImV4cCI6MTc1NjAyOTk1MCwiY2lkIjoiNTRkZmJhMmEtYjU1ZS00OGY4LWJhZDEtYWEyNTY3NTc4OTg3IiwidWlkIjoiMDB1MjNsMWluOXJVQkRXcXowaDgiLCJzY3AiOlsib2ZmbGluZV9hY2Nlc3MiLCJjYW1wYWlnbl9kYXRhIiwiY29udGFjdF9kYXRhIl0sImF1dGhfdGltZSI6MTc1NTkzMTM3NSwic3ViIjoicGFua2FqLmt1c2hlbGRpZ2lAZ21haWwuY29tIiwicGxhdGZvcm1fdXNlcl9pZCI6IjBhMDc4NjJhLWQzMDItNDU4Mi04NTJhLTJhMTcxMzBlMWI0YSJ9.BsqLT89h_iMs0tnFcurN98JciGcfb5YxyQY8ETvxLv2elXEPLFNEKycdpXbvmcsuI73u5bRf9qSHwChC5ZXgHG7nklQttD4Bd2x7AJcIT6l7bCQpE1ye3Pg74zi3Xb0Q_UCWlFQRCTzAkFDvDuHrDCkdDB18CUgTvLadZ5wJxIIMHlcZyGVuPRP9YDjnsFr4dkAA7j9ZMmnfvtf28xPE3zJcuN_fahYMkzck55vPPHksZ6TklWL5s85o-NXXE-7jGIoc1x4I6s0ej1EQNFYKGMYtPZmCnsAwhH-YDg2PIvul65pOlfMymfwLOYXZNBwH3FUN3Qjo4wgfqgosPm1cGw'))
                    ->get(env('CONSTANT_CONTACT_BASE_URL','https://api.cc.email/v3/').'account/info');

    // Constant Contact API /account/info se token validity check hoti hai
    if ($response->status() == 200) {
        return true;  // Token valid
    }
    return false;     // Token invalid / expired
}


public static function refreshAccessToken()
{
    $response = Http::asForm()->post('https://id.constantcontact.com/oauth2/default/v1/token', [
        'grant_type' => 'refresh_token',
        'refresh_token' => env('CONSTANT_CONTACT_REFRESH_TOKEN','nRu7AYKNa2hRnDFVOBQ8CZlQ7OwkI4k5qR_ayegwspU'),
        'client_id' => env('CONSTANT_CONTACT_API_KEY','54dfba2a-b55e-48f8-bad1-aa2567578987'),
        'client_secret' => env('CONSTANT_CONTACT_CLIENT_SECRET',''),
    ]);

    if($response->successful()){
        $data = $response->json();

        // New access token
        $newAccessToken = $data['access_token'];

        // Optional: Save to .env dynamically (better: database)
        file_put_contents(base_path('.env'), str_replace(
            'CONSTANT_CONTACT_ACCESS_TOKEN='.env('CONSTANT_CONTACT_ACCESS_TOKEN'),
            'CONSTANT_CONTACT_ACCESS_TOKEN='.$newAccessToken,
            file_get_contents(base_path('.env'))
        ));

        return $newAccessToken;
    }

    // Error
    info('CC Token Refresh Failed: '.$response->body());
    return null;
}

}
