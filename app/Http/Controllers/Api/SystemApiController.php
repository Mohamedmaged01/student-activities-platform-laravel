<?php

namespace App\Http\Controllers\Api;

use App\Support\DashboardOverview;
use App\Support\DatabaseIntegrity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SystemApiController extends ApiController
{
    public function health(): JsonResponse
    {
        try {
            $report = DatabaseIntegrity::assert();

            return response()->json([
                'ok' => true,
                'database' => [
                    'connected' => $report['connected'],
                    'isSchemaReady' => $report['isSchemaReady'],
                    'tablesChecked' => count($report['requiredTables']),
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage() ?: 'Database integrity check failed'], 500);
        }
    }

    public function dbStatus(): JsonResponse
    {
        try {
            $report = DatabaseIntegrity::report();

            return response()->json(['ok' => $report['isSchemaReady'], 'report' => $report]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage() ?: 'Unable to inspect database'], 500);
        }
    }

    public function dashboardOverview(Request $request): JsonResponse
    {
        try {
            DatabaseIntegrity::assert();

            $locale = $request->query('locale') === 'en' ? 'en' : 'ar';
            $validRoles = ['super_admin', 'institution_admin', 'school_admin', 'activity_leader', 'teacher', 'student'];
            $role = in_array($request->query('role'), $validRoles, true) ? $request->query('role') : 'super_admin';

            return response()->json([
                'ok' => true,
                'role' => $role,
                'locale' => $locale,
                'data' => DashboardOverview::get($locale, $role),
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage() ?: 'Dashboard overview failed'], 500);
        }
    }
}
