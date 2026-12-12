<?php

namespace App\Providers;

use App\Services\AppointmentService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {
            try {
                if (Schema::hasTable('appointments') && Schema::hasColumn('appointments', 'next_follow_up_date')) {
                    $stats = app(AppointmentService::class)->getFollowUpStats();
                    $view->with('adminFollowUpStats', $stats);
                } else {
                    $view->with('adminFollowUpStats', ['needs_call' => 0, 'urgent_total' => 0, 'actionable_total' => 0]);
                }
            } catch (\Throwable) {
                $view->with('adminFollowUpStats', ['needs_call' => 0, 'urgent_total' => 0, 'actionable_total' => 0]);
            }
        });
    }
}
