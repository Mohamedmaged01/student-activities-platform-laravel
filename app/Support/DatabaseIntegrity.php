<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;

/**
 * Schema integrity checks, ported from src/lib/database-integrity.ts.
 */
class DatabaseIntegrity
{
    public const REQUIRED_CORE_TABLES = [
        'organizations', 'schools', 'platform_users', 'roles', 'permissions', 'school_memberships',
        'activity_domains', 'library_items', 'annual_plans', 'plan_programs', 'activities',
        'activity_assignments', 'activity_participants', 'activity_attendance', 'activity_evidence',
        'approval_workflows', 'approval_decisions', 'certificates', 'report_definitions', 'report_runs',
        'subscriptions', 'audit_logs', 'dashboard_widgets', 'dashboard_user_settings',
        'ai_knowledge_documents', 'support_messages', 'dashboard_notifications', 'achievement_categories',
        'achievement_types', 'achievements', 'achievement_evidences', 'achievement_status_histories',
        'award_categories', 'badges', 'badge_awards', 'point_ledger', 'certificate_templates',
        'smart_certificates', 'public_publications',
    ];

    public static function report(): array
    {
        // Current schema: "public" on PostgreSQL, the database name on MySQL/MariaDB, "main" on SQLite.
        $existing = collect(Schema::getTables(Schema::getCurrentSchemaName()))
            ->pluck('name')
            ->sort()
            ->values()
            ->all();

        $required = self::REQUIRED_CORE_TABLES;
        sort($required);

        $missing = array_values(array_filter($required, fn ($t) => ! in_array($t, $existing, true)));
        $extra = array_values(array_filter($existing, fn ($t) => ! in_array($t, $required, true)));

        return [
            'connected' => true,
            'requiredTables' => $required,
            'existingTables' => $existing,
            'missingTables' => $missing,
            'extraTables' => $extra,
            'isSchemaReady' => count($missing) === 0,
        ];
    }

    public static function assert(): array
    {
        $report = self::report();

        if (! $report['isSchemaReady']) {
            throw new \RuntimeException('Database schema is incomplete. Missing tables: '.implode(', ', $report['missingTables']));
        }

        return $report;
    }
}
