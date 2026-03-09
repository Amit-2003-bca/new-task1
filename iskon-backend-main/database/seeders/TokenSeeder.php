<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Token;

class TokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        {
        Token::updateOrCreate(
            ['provider' => 'constant_contact'], // unique provider
            [
                'access_token' => env('CONSTANT_CONTACT_ACCESS_TOKEN'),
                'refresh_token' => env('CONSTANT_CONTACT_REFRESH_TOKEN'),
                'expires_in' => null, // अगर expire time नहीं पता तो null रहने दो
            ]
        );

        $this->command->info('✅ Constant Contact token saved in tokens table');
    }
    }
}
