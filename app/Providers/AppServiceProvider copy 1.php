<?php

namespace App\Providers;

use App\Models\Candidate;
use App\Observers\CandidateObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
use App\Models\Notification;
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
        Paginator::useBootstrapFive();
        Candidate::observe(CandidateObserver::class);
    }
    
//     public function boot(): void
// {
//     Paginator::useBootstrapFive();

//     Candidate::observe(CandidateObserver::class);

//     View::composer('*', function ($view) {

//         $user = Auth::user();

//         $recentNotifications = collect();
//         $unreadNotificationCount = 0;

//         if ($user) {

//             $query = Notification::query()
//                 ->where('deleted', 'no')
//                 ->where(function ($q) use ($user) {

//                     $q->where('visibility', 'all')
//                       ->orWhere(function ($subQuery) use ($user) {
//                           $subQuery->where('visibility', 'creator')
//                               ->where('created_by', $user->id);
//                       });
//                 });

//             $recentNotifications = (clone $query)
//                 ->orderByDesc('created_at')
//                 ->limit(5)
//                 ->get();

//             $unreadNotificationCount = (clone $query)
//                 ->where('read', 'no')
//                 ->count();
//         }

//         $view->with([
//             'recentNotifications' => $recentNotifications,
//             'unreadNotificationCount' => $unreadNotificationCount,
//         ]);
//     });
// }
}