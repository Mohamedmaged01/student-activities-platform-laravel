<?php

namespace App\Http\Controllers;

use App\Support\Demo;
use App\Support\Dict;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    private function dict(): array
    {
        return Dict::get(app()->getLocale());
    }

    public function home(): View
    {
        return view('pages.home');
    }

    public function activities(): View
    {
        return view('pages.activities', ['activities' => Demo::ACTIVITIES]);
    }

    public function activity(string $id): View
    {
        $activity = Demo::activity($id) ?? abort(404);

        return view('pages.activity', ['activity' => $activity]);
    }

    public function schools(): View
    {
        $schools = DB::table('schools')
            ->leftJoin('organizations', 'schools.organization_id', '=', 'organizations.id')
            ->where('schools.is_active', true)
            ->orderByDesc('schools.created_at')
            ->orderByDesc('schools.id')
            ->get(['schools.*', 'organizations.name as org_name']);

        return view('pages.schools', ['schools' => $schools]);
    }

    public function achievements(): View
    {
        $achievements = DB::table('achievements')
            ->leftJoin('achievement_categories', 'achievements.category_id', '=', 'achievement_categories.id')
            ->leftJoin('achievement_types', 'achievements.type_id', '=', 'achievement_types.id')
            ->leftJoin('platform_users', 'achievements.beneficiary_user_id', '=', 'platform_users.id')
            ->leftJoin('schools', 'achievements.school_id', '=', 'schools.id')
            ->leftJoin('organizations', 'achievements.organization_id', '=', 'organizations.id')
            ->where('achievements.status', 'approved')
            ->orderByDesc('achievements.points_awarded')
            ->get([
                'achievements.*',
                'achievement_categories.name as category_name',
                'achievement_types.name as type_name',
                'platform_users.full_name as user_name',
                'schools.name as school_name',
                'organizations.name as org_name',
            ]);

        return view('pages.achievements', ['achievements' => $achievements]);
    }

    public function libraries(): View
    {
        return view('pages.libraries');
    }

    public function news(): View
    {
        return view('pages.news');
    }

    public function newsItem(string $slug): View
    {
        $item = Demo::news($slug) ?? abort(404);

        return view('pages.news-item', ['item' => $item]);
    }

    public function support(): View
    {
        return view('pages.support');
    }

    public function privacy(): View
    {
        return view('pages.legal', ['page' => $this->dict()['privacy'], 'variant' => 'privacy']);
    }

    public function terms(): View
    {
        return view('pages.legal', ['page' => $this->dict()['terms'], 'variant' => 'terms']);
    }

    public function login(): View
    {
        return view('pages.login');
    }

    public function register(): View
    {
        return view('pages.register');
    }

    public function ai(): View
    {
        return view('pages.ai');
    }

    public function comingSoon(string $section): View
    {
        $title = $section === 'sitemap' ? 'Sitemap' : $this->dict()['common'][$section];

        return view('pages.coming-soon', ['title' => $title]);
    }
}
