<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['project_id', 'service_id'], 'project_service_unique');
            $table->index(['service_id', 'project_id'], 'project_service_service_lookup_idx');
        });

        Schema::create('project_team_member', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('team_member_id')->constrained('team_members')->cascadeOnDelete();
            $table->string('role_on_project', 80)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['project_id', 'team_member_id'], 'project_team_member_unique');
            $table->index(['team_member_id', 'project_id'], 'project_team_member_member_lookup_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->index(['status', 'is_featured', 'sort_order'], 'projects_public_catalog_idx');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'services_active_order_idx');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'inquiries_status_created_idx');
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->index(['sort_order', 'id'], 'team_members_order_idx');
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropIndex('team_members_order_idx');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropIndex('inquiries_status_created_idx');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex('services_active_order_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_public_catalog_idx');
        });

        Schema::dropIfExists('project_team_member');
        Schema::dropIfExists('project_service');
    }
};
