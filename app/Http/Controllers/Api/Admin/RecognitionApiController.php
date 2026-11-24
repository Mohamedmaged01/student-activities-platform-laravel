<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Awards, certificates, hall of fame / success stories and portfolios registers.
 */
class RecognitionApiController extends ApiController
{
    public function awards(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $base = fn (): Builder => DB::table('badge_awards')
            ->leftJoin('badges', 'badge_awards.badge_id', '=', 'badges.id')
            ->leftJoin('platform_users', 'badge_awards.beneficiary_user_id', '=', 'platform_users.id');

        $rows = $this->search($base(), $q, ['platform_users.full_name', 'badges.name_ar', 'badges.name_en'])
            ->leftJoin('achievements', 'badge_awards.achievement_id', '=', 'achievements.id')
            ->select(
                'badge_awards.id', 'badges.name_ar as badge_name_ar', 'badges.name_en as badge_name_en', 'badges.level',
                'platform_users.full_name as user_name', 'achievements.title as achievement_title',
                'badge_awards.status', 'badge_awards.awarded_at',
            )
            ->orderByDesc('badge_awards.awarded_at')->orderByDesc('badge_awards.id');
        $count = $this->search($base(), $q, ['platform_users.full_name', 'badges.name_ar', 'badges.name_en']);

        return $this->paginated($request, $rows, $count, fn ($r) => Row::camel($r));
    }

    public function certificates(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $columns = ['platform_users.full_name', 'smart_certificates.certificate_number'];

        $rows = $this->search(
            DB::table('smart_certificates')
                ->leftJoin('platform_users', 'smart_certificates.beneficiary_user_id', '=', 'platform_users.id')
                ->leftJoin('certificate_templates', 'smart_certificates.template_id', '=', 'certificate_templates.id')
                ->leftJoin('badge_awards', 'smart_certificates.badge_award_id', '=', 'badge_awards.id')
                ->leftJoin('badges', 'badge_awards.badge_id', '=', 'badges.id')
                ->select(
                    'smart_certificates.id', 'smart_certificates.certificate_number', 'smart_certificates.issue_reason',
                    'smart_certificates.status', 'smart_certificates.issued_at', 'platform_users.full_name as user_name',
                    'certificate_templates.name as template_name', 'badges.name_ar as badge_name',
                ),
            $q,
            $columns,
        )->orderByDesc('smart_certificates.issued_at')->orderByDesc('smart_certificates.id');
        $count = $this->search(
            DB::table('smart_certificates')->leftJoin('platform_users', 'smart_certificates.beneficiary_user_id', '=', 'platform_users.id'),
            $q,
            $columns,
        );

        return $this->paginated($request, $rows, $count, fn ($r) => Row::camel($r));
    }

    public function issueCertificate(Request $request): JsonResponse
    {
        $id = DB::table('smart_certificates')->insertGetId([
            'template_id' => $request->input('templateId'),
            'beneficiary_user_id' => $request->input('userId'),
            'badge_award_id' => $request->input('badgeAwardId'),
            'issue_reason' => $request->input('reason'),
            'certificate_number' => 'SAP-'.((int) (microtime(true) * 1000)).'-'.random_int(0, 999),
            'qr_code_token' => (string) Str::uuid(),
            'status' => 'valid',
        ]);

        return $this->ok(['data' => Row::camel(DB::table('smart_certificates')->find($id))]);
    }

    /** Shared by /api/admin/hall-of-fame and /api/admin/success-stories (identical in the original). */
    public function publications(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $columns = ['public_publications.title', 'platform_users.full_name'];
        $base = fn (): Builder => DB::table('public_publications')
            ->leftJoin('badge_awards', 'public_publications.badge_award_id', '=', 'badge_awards.id')
            ->leftJoin('platform_users', 'badge_awards.beneficiary_user_id', '=', 'platform_users.id');

        $rows = $this->search($base(), $q, $columns)
            ->leftJoin('badges', 'badge_awards.badge_id', '=', 'badges.id')
            ->select(
                'public_publications.id', 'public_publications.title', 'public_publications.story_content',
                'public_publications.is_published', 'public_publications.published_at',
                'platform_users.full_name as user_name', 'badges.name_ar as badge_name',
            )
            ->orderByDesc('public_publications.created_at')->orderByDesc('public_publications.id');

        return $this->paginated($request, $rows, $this->search($base(), $q, $columns), fn ($r) => Row::camel($r));
    }

    public function portfolios(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $columns = ['platform_users.full_name', 'organizations.name'];

        $rows = $this->search(
            DB::table('achievement_portfolios')
                ->leftJoin('platform_users', 'achievement_portfolios.user_id', '=', 'platform_users.id')
                ->leftJoin('organizations', 'achievement_portfolios.organization_id', '=', 'organizations.id')
                ->select(
                    'achievement_portfolios.id', 'platform_users.full_name as user_name', 'platform_users.email as user_email',
                    'organizations.name as org_name', 'achievement_portfolios.bio', 'achievement_portfolios.is_public',
                    'achievement_portfolios.updated_at',
                ),
            $q,
            $columns,
        )->orderByDesc('achievement_portfolios.updated_at')->orderByDesc('achievement_portfolios.id');

        $count = $this->search(
            DB::table('achievement_portfolios')
                ->leftJoin('platform_users', 'achievement_portfolios.user_id', '=', 'platform_users.id')
                ->leftJoin('organizations', 'achievement_portfolios.organization_id', '=', 'organizations.id'),
            $q,
            $columns,
        );

        return $this->paginated($request, $rows, $count, fn ($r) => Row::camel($r));
    }
}
