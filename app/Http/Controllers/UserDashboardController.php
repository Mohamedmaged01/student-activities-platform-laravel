<?php

namespace App\Http\Controllers;

use App\Support\DashboardOverview;
use App\Support\DemoSession;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $lang = app()->getLocale();
        $session = DemoSession::get();

        if (! $session) {
            return redirect("/{$lang}/login");
        }

        $defaultRole = $session['role'] === 'admin' ? 'super_admin' : $session['role'];
        $roleParam = $request->query('role');
        $role = in_array($roleParam, DashboardOverview::ROLE_ORDER, true) ? $roleParam : $defaultRole;

        return view('pages.dashboard', [
            'role' => $role,
            'data' => DashboardOverview::get($lang === 'en' ? 'en' : 'ar', $role),
        ]);
    }

    public function notifications(): View
    {
        $notifications = DB::table('dashboard_notifications')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(30)
            ->get()
            ->map(function ($n) {
                $n->payload = is_string($n->payload) ? json_decode($n->payload, true) : $n->payload;

                return $n;
            });

        return view('pages.dashboard-notifications', ['notifications' => $notifications]);
    }
}
