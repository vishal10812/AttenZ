<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionTimeoutMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $timeoutMinutes = 120; // ← apni requirement ke hisaab se change kar lena

        if (Auth::check()) {

            $lastActivity = session('last_activity_time');

            if ($lastActivity && (time() - $lastActivity) > ($timeoutMinutes * 60)) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->away('https://attenz.in/uni');
            }

            session(['last_activity_time' => time()]);
        }

        return $next($request);
    }
}