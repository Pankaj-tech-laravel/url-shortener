<?php

namespace App\Providers;

use App\Models\Invitation;
use App\Models\ShortUrl;
use App\Policies\InvitationPolicy;
use App\Policies\ShortUrlPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        ShortUrl::class => ShortUrlPolicy::class,
        Invitation::class => InvitationPolicy::class,

    ];

    public function boot(): void
    {
        Gate::define('invite', function ($user) {
            return $user->isSuperAdmin() || $user->isAdmin();
        });
    }
}
