<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            if (! Schema::hasColumn('exams', 'term_id')) {
                $table->foreignId('term_id')->nullable()->after('school_id')->constrained()->nullOnDelete();
            }
        });

        Schema::table('results', function (Blueprint $table) {
            if (! Schema::hasColumn('results', 'school_id')) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('results', 'term_id')) {
                $table->foreignId('term_id')->nullable()->after('school_id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('results', 'grading_scale_id')) {
                $table->foreignId('grading_scale_id')->nullable()->after('exam_id')->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('results', function (Blueprint $table) {
            if (Schema::hasColumn('results', 'grading_scale_id')) {
                $table->dropConstrainedForeignId('grading_scale_id');
            }
            if (Schema::hasColumn('results', 'term_id')) {
                $table->dropConstrainedForeignId('term_id');
            }
            if (Schema::hasColumn('results', 'school_id')) {
                $table->dropConstrainedForeignId('school_id');
            }
        });

        Schema::table('exams', function (Blueprint $table) {
            if (Schema::hasColumn('exams', 'term_id')) {
                $table->dropConstrainedForeignId('term_id');
            }
        });
    }
};
