<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\StudentRecord;
use App\Policies\SettingPolicy;
use App\Policies\StudentRecordPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        StudentRecord::class => StudentRecordPolicy::class,
        Setting::class => SettingPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Gates for specific high-level roles
        Gate::define('super-admin', function ($user) {
            return $user->isSuperAdmin();
        });

        Gate::define('manage-settings', function ($user) {
            return $user->isAdmin();
        });

        Gate::define('view-financials', function ($user) {
            return in_array($user->user_type, ['admin', 'super_admin', 'accountant']);
        });

        Gate::define('manage-students', function ($user) {
            return $user->isAdmin();
        });
    }
}
