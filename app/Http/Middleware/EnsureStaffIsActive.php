<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Staf yang digantung terus terkeluar pada permintaan seterusnya, walaupun sesinya masih hidup.
 */
class EnsureStaffIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $staff = $request->user('staff');

        if (! $staff->isActive()) {
            Auth::guard('staff')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['email' => __('admin.login.suspended')]);
        }

        if (! $staff->last_seen_at || $staff->last_seen_at->lt(now()->subMinute())) {
            $staff->timestamps = false;
            $staff->forceFill(['last_seen_at' => now()])->save();
            $staff->timestamps = true;
        }

        return $next($request);
    }
}
