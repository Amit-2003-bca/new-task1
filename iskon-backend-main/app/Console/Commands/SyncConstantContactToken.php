<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Token;

class SyncConstantContactToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'token:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync Constant Contact token from .env to database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Token::updateOrCreate(
            ['provider' => 'constant_contact'],
            [
                'access_token' => env('CONSTANT_CONTACT_ACCESS_TOKEN'),
                'refresh_token' => env('CONSTANT_CONTACT_REFRESH_TOKEN'),
                'expires_in' => null,
            ]
        );

        $this->info('✅ Token synced from .env to DB successfully');
    }
}
