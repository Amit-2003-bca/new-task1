<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\URL;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

       // Customize password reset URL to point to Next.js frontend
        ResetPassword::createUrlUsing(function ($notifiable, string $token) {
            $frontendUrl = 'https://www.scchs.org/resetpassword'; // Next.js reset page URL
            return $frontendUrl . '?token=' . $token . '&email=' . urlencode($notifiable->email);
        });
    }
}
