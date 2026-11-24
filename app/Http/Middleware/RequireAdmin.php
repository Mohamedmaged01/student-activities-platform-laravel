<?php

namespace App\Http\Middleware;

use App\Support\DemoSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin access guard.
 *  - Pages: redirect to /{lang}/login when signed out, /{lang}/dashboard for non-admin roles
 *    (same as the original admin layout).
 *  - API: { ok: false, error: "Unauthorized" } 401 / "Forbidden" 403 (same as authResponse()).
 */
class RequireAdmin
{
    public function handle(Request $request, Closure $next, string $mode = 'page'): Response
    {
        $session = DemoSession::get();

        if ($mode === 'api') {
            if ($session === null) {
                return response()->json(['ok' => false, 'error' => 'Unauthorized'], 401);
            }
            if (! DemoSession::isAdmin($session)) {
                return response()->json(['ok' => false, 'error' => 'Forbidden'], 403);
            }

            return $next($request);
        }

        $lang = app()->getLocale();

        if ($session === null) {
            return redirect("/{$lang}/login");
        }

        if (! DemoSession::isAdmin($session)) {
            return redirect("/{$lang}/dashboard");
        }

        return $next($request);
    }
}
