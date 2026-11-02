<?php

namespace App\Providers;

use App\Models\Candidate;
use App\Models\Notification;
use App\Observers\CandidateObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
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
        Paginator::useBootstrapFive();
        Candidate::observe(CandidateObserver::class);

        View::composer('partials.navbar', function ($view) {
            try {
                if (Auth::check() && Schema::hasTable('notifications')) {
                    $user = Auth::user();

                    $notificationsQuery = Notification::query()
                        ->with('creator')
                        ->where('deleted', 'no')
                        ->where(function ($q) use ($user) {
                            $q->where('visibility', 'all')
                                ->orWhere(function ($q2) use ($user) {
                                    $q2->where('visibility', 'creator')
                                        ->where('created_by', $user->id);
                                })
                                ->orWhere(function ($q3) use ($user) {
                                    $q3->where('visibility', 'creator')
                                        ->whereHas('creator', function ($creatorQuery) use ($user) {
                                            $creatorQuery->where('manager_id', $user->id);
                                        });
                                });
                        });

                    $unreadNotificationCount = (clone $notificationsQuery)->where('read', 'no')->count();
                    $latestNotifications = $notificationsQuery->latest('created_at')->take(5)->get();

                    $view->with('latestNotifications', $latestNotifications);
                    $view->with('unreadNotificationCount', $unreadNotificationCount);
                }
            } catch (\Throwable $e) {
                // Graceful fallback
            }
        });
    }
}
