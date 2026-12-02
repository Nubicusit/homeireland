<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = session('last_activity');

            // Only check timeout if last_activity has already been recorded
            if ($lastActivity !== null) {
                $lastActivityTime = is_numeric($lastActivity) ? (int) $lastActivity : strtotime((string) $lastActivity);
                $timeoutSeconds = (int) config('session.lifetime', 120) * 60;

                if ($lastActivityTime > 0 && (time() - $lastActivityTime > $timeoutSeconds)) {
                    Auth::logout();
                    session()->forget('last_activity');
                    return redirect()->route('login')->with('error', 'Your session has expired. Please log in again.');
                }
            }

            // Update last activity timestamp
            session(['last_activity' => now()]);
        }

        return $next($request);
    }
}
