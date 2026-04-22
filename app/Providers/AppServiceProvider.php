<?php

namespace App\Providers;

use App\Models\ChangeRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        View::composer('*', function ($view) {
            $pendingApprovalCount = 0;
            $requestUpdatesCount = 0;

            if (Auth::check() && Schema::hasTable('change_requests')) {
                $user = Auth::user();
                if ($user->role === 'admin') {
                    $pendingApprovalCount = ChangeRequest::where('status', 'pending')->count();
                } else {
                    $requestUpdatesCount = ChangeRequest::where('requested_by', $user->id)
                        ->whereIn('status', ['approved', 'rejected'])
                        ->whereNull('requester_seen_at')
                        ->count();
                }
            }

            $view->with('pendingApprovalCount', $pendingApprovalCount)
                ->with('requestUpdatesCount', $requestUpdatesCount);
        });
    }
}
