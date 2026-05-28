<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            if (! Schema::hasColumn('subjects', 'school_id')) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
        });

        Schema::table('exams', function (Blueprint $table) {
            if (! Schema::hasColumn('exams', 'school_id')) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('attendances', 'school_id')) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
        });

        Schema::table('fee_payments', function (Blueprint $table) {
            if (! Schema::hasColumn('fee_payments', 'school_id')) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fee_payments', function (Blueprint $table) {
            if (Schema::hasColumn('fee_payments', 'school_id')) {
                $table->dropConstrainedForeignId('school_id');
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'school_id')) {
                $table->dropConstrainedForeignId('school_id');
            }
        });

        Schema::table('exams', function (Blueprint $table) {
            if (Schema::hasColumn('exams', 'school_id')) {
                $table->dropConstrainedForeignId('school_id');
            }
        });

        Schema::table('subjects', function (Blueprint $table) {
            if (Schema::hasColumn('subjects', 'school_id')) {
                $table->dropConstrainedForeignId('school_id');
            }
        });
    }
};
