<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Crew;
use App\Models\CrewDocument;
use App\Models\CrewNextOfKin;
use App\Models\CrewService;
use App\Models\CrewStcw;
use App\Models\Rank;
use App\Observers\CrewActivityObserver;
use Illuminate\Support\Facades\Auth;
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
        // Crew activity history observers
        Crew::observe(CrewActivityObserver::class);
        CrewDocument::observe(CrewActivityObserver::class);
        CrewService::observe(CrewActivityObserver::class);
        CrewStcw::observe(CrewActivityObserver::class);
        CrewNextOfKin::observe(CrewActivityObserver::class);

        // Admin layout data
        View::composer('layouts.admin', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();

                $notifications = $user->unreadNotifications()
                    ->latest()
                    ->take(10)
                    ->get();

                $unreadCount = $user->unreadNotifications()->count();
            } else {
                $notifications = collect();
                $unreadCount = 0;
            }

            $companies = Company::get();

            $view->with([
                'notifications' => $notifications,
                'unreadCount' => $unreadCount,
                'companies' => $companies,
            ]);
        });

        // Global view data
        View::composer('*', function ($view) {
            $view->with(
                'ranks',
                Rank::where('status', true)->get()
            );

            $view->with(
                'company',
                Company::where('status', 1)->first()
            );
        });
    }
}