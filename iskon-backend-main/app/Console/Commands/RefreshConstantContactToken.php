<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Token;

class RefreshConstantContactToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'constantcontact:refresh-token';

    /**
     * The console command description.
     *
     * @var string
     */
     protected $description = 'Refresh Constant Contact access token';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $tokenRow = Token::where('provider', 'constant_contact')->first();
        if (!$tokenRow || now()->lt($tokenRow->expires_in)) {
        return;
        }
        $response = Http::asForm()->post('https://authz.constantcontact.com/oauth2/default/v1/token', [
        'grant_type' => 'refresh_token',
        'refresh_token' => $tokenRow->refresh_token,
        'client_id' => env('CONSTANT_CONTACT_API_KEY'),
        'client_secret' => env('CONSTANT_CONTACT_CLIENT_SECRET'),
    ]);

    $data = $response->json();

    if (isset($data['access_token'])) {
        $tokenRow->update([
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'] ?? $tokenRow->refresh_token,
            'expires_in'   => now()->addSeconds($data['expires_in']),
        ]);
    }

    }
}
