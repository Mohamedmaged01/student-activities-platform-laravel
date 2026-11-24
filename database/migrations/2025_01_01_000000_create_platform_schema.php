<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Full platform schema ported 1:1 from src/db/schema.ts (Drizzle / PostgreSQL).
 * Column names, types, defaults and foreign-key actions match the original.
 */
return new class extends Migration
{
    private function createdAt(Blueprint $t, string $name = 'created_at'): void
    {
        $t->timestampTz($name)->useCurrent();
    }

    private function fk(Blueprint $t, string $column, string $table, string $onDelete, bool $nullable = false): void
    {
        $col = $t->unsignedInteger($column);
        if ($nullable) {
            $col->nullable();
        }
        $foreign = $t->foreign($column)->references('id')->on($table);
        match ($onDelete) {
            'cascade' => $foreign->cascadeOnDelete(),
            'set null' => $foreign->nullOnDelete(),
            'restrict' => $foreign->restrictOnDelete(),
        };
    }

    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $t) {
            $t->increments('id');
            $t->string('name', 180);
            $t->string('code', 50)->unique();
            $t->string('type', 50)->default('institution');
            $t->string('city', 120)->nullable();
            $t->string('email', 180)->nullable();
            $t->string('phone', 30)->nullable();
            $t->boolean('is_active')->default(true);
            $this->createdAt($t);
        });

        Schema::create('schools', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $t->string('name', 180);
            $t->string('code', 50)->unique();
            $t->string('stage', 50)->default('general');
            $t->string('city', 120)->nullable();
            $t->string('gender', 20)->nullable()->default('all');
            $t->string('email', 180)->nullable();
            $t->string('phone', 30)->nullable();
            $t->boolean('is_active')->default(true);
            $this->createdAt($t);
        });

        Schema::create('academic_years', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $t->string('name', 80);
            $t->date('starts_on');
            $t->date('ends_on');
            $t->boolean('is_current')->default(false);
        });

        Schema::create('academic_terms', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'academic_year_id', 'academic_years', 'cascade');
            $t->string('name', 80);
            $t->date('starts_on');
            $t->date('ends_on');
            $t->integer('order')->default(1);
        });

        Schema::create('grade_levels', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'school_id', 'schools', 'cascade');
            $t->string('name', 80);
            $t->integer('sort_order')->default(1);
        });

        Schema::create('classrooms', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'school_id', 'schools', 'cascade');
            $this->fk($t, 'grade_level_id', 'grade_levels', 'set null', true);
            $t->string('name', 80);
            $t->integer('capacity')->nullable()->default(30);
            $t->boolean('is_active')->default(true);
        });

        Schema::create('platform_users', function (Blueprint $t) {
            $t->increments('id');
            $t->string('full_name', 180);
            $t->string('email', 180)->unique();
            $t->string('password', 255)->nullable();
            $t->string('phone', 30)->nullable();
            $t->string('account_type', 40)->default('student');
            $t->string('locale', 8)->default('ar');
            $t->string('status', 30)->default('active');
            $this->createdAt($t);
        });

        Schema::create('roles', function (Blueprint $t) {
            $t->increments('id');
            $t->string('code', 60)->unique();
            $t->string('name', 120);
            $t->string('scope', 40)->default('school');
        });

        Schema::create('permissions', function (Blueprint $t) {
            $t->increments('id');
            $t->string('code', 100)->unique();
            $t->string('name', 150);
            $t->string('module', 80);
        });

        Schema::create('role_permissions', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'role_id', 'roles', 'cascade');
            $this->fk($t, 'permission_id', 'permissions', 'cascade');
        });

        Schema::create('school_memberships', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'user_id', 'platform_users', 'cascade');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $this->fk($t, 'school_id', 'schools', 'cascade', true);
            $this->fk($t, 'role_id', 'roles', 'restrict');
            $t->boolean('is_primary')->default(false);
            $t->string('status', 30)->default('active');
            $t->timestampTz('joined_at')->useCurrent();
        });

        Schema::create('activity_domains', function (Blueprint $t) {
            $t->increments('id');
            $t->string('name', 120);
            $t->string('code', 60)->unique();
            $t->text('description')->nullable();
        });

        Schema::create('library_items', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $this->fk($t, 'domain_id', 'activity_domains', 'set null', true);
            $t->string('library_type', 30)->default('reference');
            $t->string('title', 220);
            $t->text('description')->nullable();
            $t->string('status', 30)->default('published');
            $t->string('version_label', 50)->nullable()->default('v1.0');
            $t->text('file_url')->nullable();
            $t->jsonb('metadata')->nullable();
            $t->timestampTz('published_at')->nullable();
            $this->createdAt($t);
        });

        Schema::create('annual_plans', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $this->fk($t, 'school_id', 'schools', 'cascade');
            $this->fk($t, 'academic_year_id', 'academic_years', 'cascade');
            $t->string('title', 220);
            $t->text('vision')->nullable();
            $t->jsonb('goals')->nullable();
            $t->string('status', 30)->default('draft');
            $t->text('file_url')->nullable();
            $t->string('file_name', 255)->nullable();
            $this->fk($t, 'owner_user_id', 'platform_users', 'set null', true);
            $this->createdAt($t);
        });

        Schema::create('plan_programs', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'annual_plan_id', 'annual_plans', 'cascade');
            $this->fk($t, 'domain_id', 'activity_domains', 'set null', true);
            $t->string('title', 220);
            $t->text('description')->nullable();
            $t->jsonb('objectives')->nullable();
            $t->jsonb('indicators')->nullable();
            $t->integer('estimated_budget')->nullable()->default(0);
            $t->string('status', 30)->default('planned');
        });

        Schema::create('activities', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $this->fk($t, 'school_id', 'schools', 'cascade');
            $this->fk($t, 'program_id', 'plan_programs', 'set null', true);
            $this->fk($t, 'domain_id', 'activity_domains', 'set null', true);
            $t->string('title', 220);
            $t->text('summary')->nullable();
            $t->string('target_audience', 120)->nullable();
            $t->timestampTz('starts_on')->nullable();
            $t->timestampTz('ends_on')->nullable();
            $t->string('location', 180)->nullable();
            $t->string('status', 30)->default('draft');
            $t->jsonb('unified_record')->nullable();
            $this->fk($t, 'created_by_user_id', 'platform_users', 'set null', true);
            $this->createdAt($t);
        });

        Schema::create('activity_assignments', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'activity_id', 'activities', 'cascade');
            $this->fk($t, 'assigned_to_user_id', 'platform_users', 'cascade');
            $t->string('task_title', 180);
            $t->timestampTz('due_at')->nullable();
            $t->string('status', 30)->default('pending');
        });

        Schema::create('activity_participants', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'activity_id', 'activities', 'cascade');
            $this->fk($t, 'user_id', 'platform_users', 'cascade', true);
            $t->string('participant_name', 180)->nullable();
            $t->string('participant_type', 40)->default('student');
            $this->fk($t, 'classroom_id', 'classrooms', 'set null', true);
            $t->string('status', 30)->default('registered');
        });

        Schema::create('activity_attendance', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'participant_id', 'activity_participants', 'cascade');
            $this->fk($t, 'activity_id', 'activities', 'cascade');
            $t->string('attendance_status', 30)->default('present');
            $t->timestampTz('checked_at')->nullable()->useCurrent();
        });

        Schema::create('activity_evidence', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'activity_id', 'activities', 'cascade');
            $this->fk($t, 'uploaded_by_user_id', 'platform_users', 'set null', true);
            $t->string('title', 220);
            $t->string('evidence_type', 40)->default('image');
            $t->text('file_url')->nullable();
            $t->text('notes')->nullable();
            $this->createdAt($t);
        });

        // ── Achievements / recognition core ──

        Schema::create('achievement_categories', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->string('name', 180);
            $t->string('code', 80)->unique();
            $t->string('target_group', 50)->default('student');
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $this->createdAt($t);
        });

        Schema::create('achievement_types', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'category_id', 'achievement_categories', 'cascade');
            $t->string('name', 180);
            $t->string('code', 80)->unique();
            $t->integer('default_points')->default(0);
            $t->boolean('requires_evaluation')->default(false);
            $t->boolean('is_active')->default(true);
        });

        Schema::create('achievements', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $this->fk($t, 'school_id', 'schools', 'set null', true);
            $this->fk($t, 'academic_year_id', 'academic_years', 'set null', true);
            $this->fk($t, 'academic_term_id', 'academic_terms', 'set null', true);
            $this->fk($t, 'category_id', 'achievement_categories', 'set null', true);
            $this->fk($t, 'type_id', 'achievement_types', 'set null', true);
            $this->fk($t, 'activity_id', 'activities', 'set null', true);
            $this->fk($t, 'annual_plan_id', 'annual_plans', 'set null', true);
            $this->fk($t, 'beneficiary_user_id', 'platform_users', 'set null', true);
            $t->string('beneficiary_type', 50)->default('student');
            $t->string('title', 220);
            $t->text('description')->nullable();
            $t->text('result_summary')->nullable();
            $t->string('level', 60)->nullable()->default('bronze');
            $t->integer('points_awarded')->default(0);
            $t->string('status', 30)->default('draft');
            $t->date('achieved_at')->nullable();
            $this->fk($t, 'approved_by_user_id', 'platform_users', 'set null', true);
            $t->timestampTz('approved_at')->nullable();
            $this->fk($t, 'created_by_user_id', 'platform_users', 'set null', true);
            $this->createdAt($t);
        });

        Schema::create('achievement_evidences', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'achievement_id', 'achievements', 'cascade');
            $t->string('title', 220);
            $t->string('evidence_type', 40)->default('document');
            $t->text('file_url')->nullable();
            $t->string('file_name', 255)->nullable();
            $this->fk($t, 'uploaded_by_user_id', 'platform_users', 'set null', true);
            $t->string('verification_status', 30)->default('pending');
            $t->text('reviewer_notes')->nullable();
            $this->createdAt($t);
        });

        Schema::create('achievement_status_histories', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'achievement_id', 'achievements', 'cascade');
            $t->string('old_status', 30)->nullable();
            $t->string('new_status', 30);
            $t->text('reason')->nullable();
            $this->fk($t, 'changed_by_user_id', 'platform_users', 'set null', true);
            $t->timestampTz('changed_at')->useCurrent();
        });

        Schema::create('approval_workflows', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $this->fk($t, 'school_id', 'schools', 'cascade', true);
            $t->string('entity_type', 50)->default('activity');
            $t->string('name', 180);
            $t->jsonb('steps')->nullable();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('approval_decisions', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'workflow_id', 'approval_workflows', 'cascade');
            $this->fk($t, 'activity_id', 'activities', 'cascade', true);
            $this->fk($t, 'actor_user_id', 'platform_users', 'set null', true);
            $t->string('decision', 30)->default('pending');
            $t->text('comment')->nullable();
            $t->timestampTz('decided_at')->nullable()->useCurrent();
        });

        Schema::create('certificates', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'activity_id', 'activities', 'cascade');
            $this->fk($t, 'participant_id', 'activity_participants', 'cascade');
            $t->string('certificate_number', 80)->unique();
            $t->timestampTz('issued_at')->useCurrent();
        });

        Schema::create('report_definitions', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->string('name', 180);
            $t->string('code', 80)->unique();
            $t->string('report_type', 50)->default('activity_summary');
            $t->jsonb('config')->nullable();
        });

        Schema::create('report_runs', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'report_definition_id', 'report_definitions', 'cascade');
            $this->fk($t, 'requested_by_user_id', 'platform_users', 'set null', true);
            $t->string('status', 30)->default('queued');
            $t->text('output_url')->nullable();
            $t->timestampTz('requested_at')->useCurrent();
        });

        Schema::create('subscriptions', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade');
            $t->string('plan_code', 60);
            $t->string('status', 30)->default('active');
            $t->date('starts_on')->nullable();
            $t->date('ends_on')->nullable();
            $t->integer('max_schools')->nullable()->default(1);
            $t->integer('max_users')->nullable()->default(50);
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $this->fk($t, 'school_id', 'schools', 'cascade', true);
            $this->fk($t, 'actor_user_id', 'platform_users', 'set null', true);
            $t->string('action', 120);
            $t->string('entity_type', 80);
            $t->string('entity_id', 80)->nullable();
            $t->jsonb('details')->nullable();
            $this->createdAt($t);
        });

        Schema::create('dashboard_widgets', function (Blueprint $t) {
            $t->increments('id');
            $t->string('code', 80)->unique();
            $t->string('name', 180);
            $t->string('role_scope', 40)->default('all');
            $t->jsonb('config')->nullable();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('dashboard_user_settings', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'user_id', 'platform_users', 'cascade');
            $t->jsonb('layout')->nullable();
            $t->jsonb('filters')->nullable();
            $t->timestampTz('updated_at')->useCurrent();
        });

        Schema::create('ai_knowledge_documents', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->string('title', 220);
            $t->text('content');
            $t->string('source_type', 40)->default('manual');
            $t->string('sync_status', 30)->default('ready');
            $this->createdAt($t);
        });

        Schema::create('support_messages', function (Blueprint $t) {
            $t->increments('id');
            $t->string('name', 120);
            $t->string('phone', 30);
            $t->string('email', 180);
            $t->text('message');
            $t->string('locale', 8)->default('ar');
            $t->string('source', 60)->default('support_page');
            $t->string('status', 30)->default('new');
            $this->createdAt($t);
        });

        Schema::create('dashboard_notifications', function (Blueprint $t) {
            $t->increments('id');
            $t->string('type', 50)->default('support_message');
            $t->string('title', 200);
            $t->text('body');
            $t->string('target_role', 50)->default('super_admin');
            $t->string('target_entity', 60)->nullable();
            $t->integer('target_entity_id')->nullable();
            $t->boolean('is_read')->default(false);
            $t->jsonb('payload')->nullable();
            $this->createdAt($t);
        });

        Schema::create('message_replies', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'support_message_id', 'support_messages', 'cascade', true);
            $this->fk($t, 'notification_id', 'dashboard_notifications', 'cascade', true);
            $t->string('sender_name', 180);
            $t->string('sender_role', 60)->default('admin');
            $t->text('body');
            $this->createdAt($t);
        });

        // ── Evaluation & excellence module ──

        Schema::create('evaluation_domains', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->string('name', 180);
            $t->string('code', 60)->unique();
            $t->text('description')->nullable();
            $t->integer('min_score')->nullable()->default(0);
            $t->boolean('is_active')->default(true);
            $this->createdAt($t);
        });

        Schema::create('evaluation_committees', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $this->fk($t, 'domain_id', 'evaluation_domains', 'set null', true);
            $t->string('name', 220);
            $this->fk($t, 'chair_user_id', 'platform_users', 'set null', true);
            $t->string('status', 30)->default('active');
            $t->date('starts_on')->nullable();
            $t->date('ends_on')->nullable();
            $t->text('description')->nullable();
            $this->createdAt($t);
        });

        Schema::create('evaluation_committee_members', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'committee_id', 'evaluation_committees', 'cascade');
            $this->fk($t, 'user_id', 'platform_users', 'cascade');
            $t->string('role', 60)->default('judge');
            $t->string('status', 30)->default('active');
            $t->timestampTz('assigned_at')->useCurrent();
        });

        Schema::create('evaluation_cycles', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->string('name', 220);
            $this->fk($t, 'academic_year_id', 'academic_years', 'set null', true);
            $t->date('starts_on');
            $t->date('ends_on');
            $t->date('nomination_deadline')->nullable();
            $t->date('evaluation_deadline')->nullable();
            $t->string('status', 40)->default('setup');
            $t->integer('min_judges_per_activity')->default(3);
            $t->string('scoring_method', 40)->default('average');
            $t->integer('max_deviation')->nullable()->default(20);
            $this->createdAt($t);
        });

        Schema::create('evaluation_templates', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'domain_id', 'evaluation_domains', 'set null', true);
            $this->fk($t, 'cycle_id', 'evaluation_cycles', 'set null', true);
            $t->string('name', 220);
            $t->string('version', 20)->default('1.0');
            $t->integer('total_score')->default(100);
            $t->string('status', 30)->default('draft');
            $this->createdAt($t);
        });

        Schema::create('evaluation_criteria', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'template_id', 'evaluation_templates', 'cascade');
            $t->string('axis', 180)->nullable();
            $t->string('name', 220);
            $t->text('description')->nullable();
            $t->integer('max_score')->default(10);
            $t->integer('weight')->default(10);
            $t->string('criteria_type', 40)->default('numeric');
            $t->integer('sort_order')->default(1);
            $t->boolean('requires_evidence')->default(false);
            $t->text('instructions')->nullable();
        });

        Schema::create('evaluation_nominations', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'cycle_id', 'evaluation_cycles', 'cascade');
            $this->fk($t, 'activity_id', 'activities', 'cascade');
            $this->fk($t, 'domain_id', 'evaluation_domains', 'set null', true);
            $this->fk($t, 'school_id', 'schools', 'set null', true);
            $t->string('nominated_by', 120)->nullable();
            $t->string('status', 30)->default('pending');
            $t->text('notes')->nullable();
            $this->createdAt($t);
        });

        Schema::create('evaluation_assignments', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'nomination_id', 'evaluation_nominations', 'cascade');
            $this->fk($t, 'judge_user_id', 'platform_users', 'cascade');
            $this->fk($t, 'template_id', 'evaluation_templates', 'cascade');
            $t->string('status', 30)->default('assigned');
            $t->timestampTz('due_at')->nullable();
            $t->timestampTz('started_at')->nullable();
            $t->timestampTz('submitted_at')->nullable();
            $t->integer('total_score')->nullable();
            $t->text('notes')->nullable();
            $t->timestampTz('assigned_at')->useCurrent();
        });

        Schema::create('evaluation_scores', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'assignment_id', 'evaluation_assignments', 'cascade');
            $this->fk($t, 'criteria_id', 'evaluation_criteria', 'cascade');
            $t->integer('score')->default(0);
            $t->text('comment')->nullable();
        });

        Schema::create('evaluation_results', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'nomination_id', 'evaluation_nominations', 'cascade');
            $this->fk($t, 'cycle_id', 'evaluation_cycles', 'cascade');
            $t->integer('average_score')->nullable();
            $t->integer('judges_count')->default(0);
            $t->integer('deviation')->nullable();
            $t->integer('rank')->nullable();
            $t->string('excellence_level', 60)->nullable();
            $t->string('status', 40)->default('pending');
            $this->fk($t, 'approved_by', 'platform_users', 'set null', true);
            $t->timestampTz('approved_at')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestampTz('calculated_at')->nullable();
        });

        Schema::create('evaluation_appeals', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'result_id', 'evaluation_results', 'cascade');
            $t->string('appealed_by', 180);
            $t->text('reason');
            $t->string('status', 30)->default('submitted');
            $t->text('decision')->nullable();
            $this->fk($t, 'decided_by', 'platform_users', 'set null', true);
            $t->timestampTz('decided_at')->nullable();
            $this->createdAt($t);
        });

        Schema::create('evaluation_awards', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'result_id', 'evaluation_results', 'cascade');
            $this->fk($t, 'cycle_id', 'evaluation_cycles', 'cascade');
            $t->string('award_title', 220);
            $t->string('award_level', 60)->default('excellence');
            $t->string('certificate_number', 80)->nullable()->unique();
            $t->timestampTz('issued_at')->nullable();
            $t->string('status', 30)->default('pending');
        });

        Schema::create('evaluation_audit_logs', function (Blueprint $t) {
            $t->increments('id');
            $t->string('entity_type', 60);
            $t->integer('entity_id');
            $t->string('action', 80);
            $this->fk($t, 'actor_user_id', 'platform_users', 'set null', true);
            $t->jsonb('old_value')->nullable();
            $t->jsonb('new_value')->nullable();
            $t->text('reason')->nullable();
            $this->createdAt($t);
        });

        // ── Awards, badges & hall of fame ──

        Schema::create('award_categories', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->string('name', 180);
            $t->string('code', 60)->unique();
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $this->createdAt($t);
        });

        Schema::create('badges', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'award_category_id', 'award_categories', 'cascade');
            $t->string('name_ar', 220);
            $t->string('name_en', 220);
            $t->text('description')->nullable();
            $t->string('level', 50)->default('bronze');
            $t->string('target_audience', 50)->default('student');
            $t->integer('required_points')->default(0);
            $t->text('icon_url')->nullable();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('badge_awards', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'badge_id', 'badges', 'cascade');
            $this->fk($t, 'beneficiary_user_id', 'platform_users', 'cascade');
            $this->fk($t, 'achievement_id', 'achievements', 'set null', true);
            $this->fk($t, 'evaluation_result_id', 'evaluation_results', 'set null', true);
            $this->fk($t, 'approved_by_user_id', 'platform_users', 'set null', true);
            $t->timestampTz('awarded_at')->useCurrent();
            $t->string('status', 30)->default('approved');
            $t->text('notes')->nullable();
        });

        Schema::create('point_ledger', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'user_id', 'platform_users', 'cascade');
            $this->fk($t, 'achievement_id', 'achievements', 'set null', true);
            $t->integer('points');
            $t->string('transaction_type', 30)->default('credit');
            $t->text('reason');
            $this->createdAt($t);
        });

        Schema::create('certificate_templates', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->string('name', 220);
            $t->text('background_url')->nullable();
            $t->jsonb('layout_config')->nullable();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('smart_certificates', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'template_id', 'certificate_templates', 'restrict');
            $this->fk($t, 'beneficiary_user_id', 'platform_users', 'cascade');
            $this->fk($t, 'badge_award_id', 'badge_awards', 'set null', true);
            $t->text('issue_reason');
            $t->string('certificate_number', 120)->unique();
            $t->string('qr_code_token', 120)->unique();
            $t->string('status', 30)->default('valid');
            $t->timestampTz('issued_at')->useCurrent();
        });

        Schema::create('public_publications', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'badge_award_id', 'badge_awards', 'cascade');
            $t->string('title', 220);
            $t->text('story_content')->nullable();
            $t->text('image_url')->nullable();
            $t->boolean('is_published')->default(false);
            $this->fk($t, 'published_by_user_id', 'platform_users', 'set null', true);
            $t->timestampTz('published_at')->nullable();
            $this->createdAt($t);
        });

        Schema::create('achievement_portfolios', function (Blueprint $t) {
            $t->increments('id');
            $this->fk($t, 'user_id', 'platform_users', 'cascade');
            $this->fk($t, 'organization_id', 'organizations', 'cascade', true);
            $t->text('bio')->nullable();
            $t->text('profile_url')->nullable();
            $t->boolean('is_public')->default(true);
            $t->jsonb('theme_config')->nullable();
            $t->timestampTz('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        $tables = [
            'achievement_portfolios', 'public_publications', 'smart_certificates', 'certificate_templates',
            'point_ledger', 'badge_awards', 'badges', 'award_categories', 'evaluation_audit_logs',
            'evaluation_awards', 'evaluation_appeals', 'evaluation_results', 'evaluation_scores',
            'evaluation_assignments', 'evaluation_nominations', 'evaluation_criteria', 'evaluation_templates',
            'evaluation_cycles', 'evaluation_committee_members', 'evaluation_committees', 'evaluation_domains',
            'message_replies', 'dashboard_notifications', 'support_messages', 'ai_knowledge_documents',
            'dashboard_user_settings', 'dashboard_widgets', 'audit_logs', 'subscriptions', 'report_runs',
            'report_definitions', 'certificates', 'approval_decisions', 'approval_workflows',
            'achievement_status_histories', 'achievement_evidences', 'achievements', 'achievement_types',
            'achievement_categories', 'activity_evidence', 'activity_attendance', 'activity_participants',
            'activity_assignments', 'activities', 'plan_programs', 'annual_plans', 'library_items',
            'activity_domains', 'school_memberships', 'role_permissions', 'permissions', 'roles',
            'platform_users', 'classrooms', 'grade_levels', 'academic_terms', 'academic_years', 'schools',
            'organizations',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
