<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Clear all user data to start fresh
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        // Truncate user-related tables
        DB::table('users')->truncate();
        if (Schema::hasTable('audit_logs')) {
            DB::table('audit_logs')->truncate();
        }
        if (Schema::hasTable('notifications')) {
            DB::table('notifications')->truncate();
        }
        if (Schema::hasTable('notification_preferences')) {
            DB::table('notification_preferences')->truncate();
        }
        if (Schema::hasTable('students')) {
            DB::table('students')->truncate();
        }
        if (Schema::hasTable('teachers')) {
            DB::table('teachers')->truncate();
        }
        if (Schema::hasTable('school_parents')) {
            DB::table('school_parents')->truncate();
        }
        if (Schema::hasTable('staff')) {
            DB::table('staff')->truncate();
        }

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        // Step 2: Add super_admin_id column to users table
        // Super admin: super_admin_id = 1 (or some ID), school_id = NULL
        // School users: super_admin_id = NULL, school_id = (school ID)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'super_admin_id')) {
                $table->foreignId('super_admin_id')->nullable()->after('id')->comment('Non-null for super admins only');
            }

            // Make school_id nullable so super admins don't need a school
            if (Schema::hasColumn('users', 'school_id')) {
                $table->foreignId('school_id')->nullable()->change();
            } else {
                $table->foreignId('school_id')->nullable()->after('super_admin_id');
            }

            // Add login_id if not exists
            if (!Schema::hasColumn('users', 'login_id')) {
                $table->string('login_id')->unique()->nullable()->after('email');
            }

            // Add is_active column for user status
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        // Step 3: Add school identifier column
        // This will be the unique ID that users use to access the portal
        Schema::table('schools', function (Blueprint $table) {
            if (!Schema::hasColumn('schools', 'school_code')) {
                $table->string('school_code')->unique()->nullable()->after('id')->comment('Unique school identifier for portal access');
            }

            if (!Schema::hasColumn('schools', 'portal_url')) {
                $table->string('portal_url')->nullable()->after('school_code')->comment('Portal URL or subdomain');
            }

            if (!Schema::hasColumn('schools', 'admin_email')) {
                $table->string('admin_email')->nullable()->after('email')->comment('Primary admin email for the school');
            }
        });

        // Step 4: Create indexes for performance
        Schema::table('users', function (Blueprint $table) {
            $table->index('super_admin_id');
            $table->index('school_id');
            $table->index('role');
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->index('school_code');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove columns added in this migration
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'super_admin_id')) {
                $table->dropColumn('super_admin_id');
            }
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        Schema::table('schools', function (Blueprint $table) {
            if (Schema::hasColumn('schools', 'school_code')) {
                $table->dropColumn('school_code');
            }
            if (Schema::hasColumn('schools', 'portal_url')) {
                $table->dropColumn('portal_url');
            }
            if (Schema::hasColumn('schools', 'admin_email')) {
                $table->dropColumn('admin_email');
            }
        });

        // Remove indexes
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['super_admin_id']);
            $table->dropIndex(['school_id']);
            $table->dropIndex(['role']);
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->dropIndex(['school_code']);
            $table->dropIndex(['status']);
        });
    }
};
