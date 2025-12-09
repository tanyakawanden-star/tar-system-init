<?php
namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Str;
use App\Models\TravelRequest;
use App\Policies\TravelRequestPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        TravelRequest::class => TravelRequestPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        // Example gate: only supervisors can approve at supervisor level
        Gate::define('approve-supervisor', function($user, $tar){
            return $user->hasRole('supervisor') && $tar->status === 'pending_supervisor';
        });

        Gate::define('approve-md', function($user, $tar){
            return $user->hasRole('md') && $tar->status === 'pending_md';
        });
    }
}
