<?php

use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Api\Admin\AchievementApiController;
use App\Http\Controllers\Api\Admin\ActivityApiController;
use App\Http\Controllers\Api\Admin\AnalyticsApiController;
use App\Http\Controllers\Api\Admin\ApprovalApiController;
use App\Http\Controllers\Api\Admin\EvaluationApiController;
use App\Http\Controllers\Api\Admin\NotificationApiController;
use App\Http\Controllers\Api\Admin\OrganizationApiController;
use App\Http\Controllers\Api\Admin\PlanApiController;
use App\Http\Controllers\Api\Admin\RecognitionApiController;
use App\Http\Controllers\Api\Admin\ReportApiController;
use App\Http\Controllers\Api\Admin\SchoolApiController;
use App\Http\Controllers\Api\Admin\StudentApiController;
use App\Http\Controllers\Api\Admin\UserApiController;
use App\Http\Controllers\Api\AssistantApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\SupportApiController;
use App\Http\Controllers\Api\SystemApiController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserDashboardController;
use App\Support\Dict;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| JSON API (same paths and payloads as the Next.js route handlers)
|--------------------------------------------------------------------------
| These live in the web group so they share the session (demo login) and CSRF protection.
*/
Route::prefix('api')->group(function () {
    Route::post('auth/login', [AuthApiController::class, 'login']);
    Route::post('auth/logout', [AuthApiController::class, 'logout']);
    Route::get('auth/me', [AuthApiController::class, 'me']);

    Route::post('assistant', [AssistantApiController::class, 'ask']);
    Route::post('support', [SupportApiController::class, 'store']);

    Route::get('health', [SystemApiController::class, 'health']);
    Route::get('db/status', [SystemApiController::class, 'dbStatus']);
    Route::get('dashboard/overview', [SystemApiController::class, 'dashboardOverview']);

    Route::prefix('admin')->middleware('admin:api')->group(function () {
        Route::get('organizations', [OrganizationApiController::class, 'index']);
        Route::post('organizations', [OrganizationApiController::class, 'store']);
        Route::put('organizations/{id}', [OrganizationApiController::class, 'update']);
        Route::delete('organizations/{id}', [OrganizationApiController::class, 'destroy']);

        Route::get('schools', [SchoolApiController::class, 'index']);
        Route::post('schools', [SchoolApiController::class, 'store']);
        Route::put('schools/{id}', [SchoolApiController::class, 'update']);
        Route::delete('schools/{id}', [SchoolApiController::class, 'destroy']);

        Route::get('students', [StudentApiController::class, 'index']);
        Route::post('students', [StudentApiController::class, 'store']);
        Route::put('students/{id}', [StudentApiController::class, 'update']);
        Route::delete('students/{id}', [StudentApiController::class, 'destroy']);

        Route::get('users', [UserApiController::class, 'index']);
        Route::post('users', [UserApiController::class, 'store']);
        Route::put('users/{id}', [UserApiController::class, 'update']);
        Route::delete('users/{id}', [UserApiController::class, 'destroy']);

        Route::get('activities', [ActivityApiController::class, 'index']);
        Route::post('activities', [ActivityApiController::class, 'store']);
        Route::put('activities/{id}', [ActivityApiController::class, 'update']);
        Route::delete('activities/{id}', [ActivityApiController::class, 'destroy']);

        Route::get('plans/meta', [PlanApiController::class, 'meta']);
        Route::post('plans/upload', [PlanApiController::class, 'upload']);
        Route::get('plans', [PlanApiController::class, 'index']);
        Route::post('plans', [PlanApiController::class, 'store']);
        Route::put('plans/{id}', [PlanApiController::class, 'update']);
        Route::delete('plans/{id}', [PlanApiController::class, 'destroy']);

        Route::get('achievements/meta', [AchievementApiController::class, 'meta']);
        Route::get('achievements', [AchievementApiController::class, 'index']);
        Route::post('achievements', [AchievementApiController::class, 'store']);
        Route::put('achievements/{id}', [AchievementApiController::class, 'update']);
        Route::delete('achievements/{id}', [AchievementApiController::class, 'destroy']);
        Route::post('achievements/{id}/verify', [AchievementApiController::class, 'verify']);

        Route::get('approvals', [ApprovalApiController::class, 'index']);
        Route::put('approvals/{id}', [ApprovalApiController::class, 'update']);

        Route::get('awards', [RecognitionApiController::class, 'awards']);
        Route::get('certificates', [RecognitionApiController::class, 'certificates']);
        Route::post('certificates/issue', [RecognitionApiController::class, 'issueCertificate']);
        Route::get('hall-of-fame', [RecognitionApiController::class, 'publications']);
        Route::get('success-stories', [RecognitionApiController::class, 'publications']);
        Route::get('portfolios', [RecognitionApiController::class, 'portfolios']);

        Route::get('evaluation/appeals', [EvaluationApiController::class, 'appeals']);
        Route::post('evaluation/appeals', [EvaluationApiController::class, 'storeAppeal']);

        Route::get('dashboard/analytics', [AnalyticsApiController::class, 'index']);
        Route::get('reports/export', [ReportApiController::class, 'export']);

        Route::get('notifications/list', [NotificationApiController::class, 'list']);
        Route::get('notifications/messages', [NotificationApiController::class, 'messages']);
        Route::post('notifications/read-all', [NotificationApiController::class, 'readAll']);
        Route::get('notifications/replies', [NotificationApiController::class, 'replies']);
        Route::post('notifications/reply', [NotificationApiController::class, 'reply']);
        Route::post('notifications/send', [NotificationApiController::class, 'send']);
        Route::post('notifications/{id}/read', [NotificationApiController::class, 'markRead']);
        Route::get('notifications/{id}', [NotificationApiController::class, 'show']);
        Route::put('notifications/{id}', [NotificationApiController::class, 'update']);
        Route::delete('notifications/{id}', [NotificationApiController::class, 'destroy']);
    });
});

/*
|--------------------------------------------------------------------------
| Localised pages: /{lang}/...  (lang = ar | en)
|--------------------------------------------------------------------------
*/
Route::prefix('{lang}')
    ->where(['lang' => 'ar|en'])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', [PublicController::class, 'home']);
        Route::get('activities', [PublicController::class, 'activities']);
        Route::get('activities/{id}', [PublicController::class, 'activity']);
        Route::get('schools', [PublicController::class, 'schools']);
        Route::get('achievements', [PublicController::class, 'achievements']);
        Route::get('libraries', [PublicController::class, 'libraries']);
        Route::get('news', [PublicController::class, 'news']);
        Route::get('news/{slug}', [PublicController::class, 'newsItem']);
        Route::get('support', [PublicController::class, 'support']);
        Route::get('privacy', [PublicController::class, 'privacy']);
        Route::get('terms', [PublicController::class, 'terms']);
        Route::get('login', [PublicController::class, 'login']);
        Route::get('register', [PublicController::class, 'register']);
        Route::get('ai', [PublicController::class, 'ai']);
        Route::get('academy', [PublicController::class, 'comingSoon'])->defaults('section', 'academy');
        Route::get('competitions', [PublicController::class, 'comingSoon'])->defaults('section', 'competitions');
        Route::get('talents', [PublicController::class, 'comingSoon'])->defaults('section', 'talents');
        Route::get('sitemap', [PublicController::class, 'comingSoon'])->defaults('section', 'sitemap');

        Route::get('dashboard', [UserDashboardController::class, 'index']);
        Route::get('dashboard/notifications', [UserDashboardController::class, 'notifications']);

        Route::prefix('admin')->middleware('admin')->group(function () {
            Route::get('dashboard', [AdminPageController::class, 'dashboard']);
            Route::get('notifications', [AdminPageController::class, 'notifications']);
            Route::get('institutions', [AdminPageController::class, 'institutions']);
            Route::get('schools', [AdminPageController::class, 'schools']);
            Route::get('students', [AdminPageController::class, 'students']);
            Route::get('users', [AdminPageController::class, 'users']);
            Route::get('plans', [AdminPageController::class, 'plans']);
            Route::get('activities', [AdminPageController::class, 'activities']);
            Route::get('evaluation', [AdminPageController::class, 'evaluation']);
            Route::get('evaluation/appeals', [AdminPageController::class, 'appeals']);
            Route::get('evaluation/committees', [AdminPageController::class, 'committees']);
            Route::get('evaluation/cycles', [AdminPageController::class, 'cycles']);
            Route::get('evaluation/nominations', [AdminPageController::class, 'nominations']);
            Route::get('evaluation/results', [AdminPageController::class, 'results']);
            Route::get('achievements', [AdminPageController::class, 'achievements']);
            Route::get('achievements/verify', [AdminPageController::class, 'verifyAchievements']);
            Route::get('awards', [AdminPageController::class, 'awards']);
            Route::get('certificates', [AdminPageController::class, 'certificates']);
            Route::get('hall-of-fame', [AdminPageController::class, 'hallOfFame']);
            Route::get('achievement-portfolios', [AdminPageController::class, 'portfolios']);
            Route::get('success-stories', [AdminPageController::class, 'successStories']);
            Route::get('approvals', [AdminPageController::class, 'approvals']);
            Route::get('reports', [AdminPageController::class, 'reports']);
            Route::get('settings', [AdminPageController::class, 'settings']);
        });
    });

/*
|--------------------------------------------------------------------------
| Locale redirect (replaces src/middleware.ts)
|--------------------------------------------------------------------------
| Any path without a locale prefix is redirected to the default locale.
*/
Route::get('/', fn () => redirect('/'.Dict::DEFAULT_LOCALE));

Route::fallback(function (Request $request) {
    $path = '/'.ltrim($request->path(), '/');
    $missingLocale = collect(Dict::LOCALES)->every(
        fn ($l) => ! str_starts_with($path, "/{$l}/") && $path !== "/{$l}"
    );

    // Same exclusions as the original middleware matcher:
    // /((?!api|_next/static|_next/image|images|favicon.ico|.*\.jpg|.*\.png).*)
    $excluded = preg_match('#^/(api|_next/static|_next/image|images|favicon\.ico|.*\.jpg|.*\.png)#', $path) === 1;

    if ($missingLocale && ! $excluded) {
        return redirect('/'.Dict::DEFAULT_LOCALE.($path === '/' ? '' : $path));
    }

    abort(404);
});
