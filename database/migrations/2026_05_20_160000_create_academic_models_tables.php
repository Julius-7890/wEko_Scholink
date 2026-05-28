<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., "2025-2026"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();

            $table->unique(['school_id', 'name']);
            $table->index(['school_id', 'is_current']);
        });

        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., "Term 1", "Fall"
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();

            $table->unique(['academic_year_id', 'name']);
            $table->index(['academic_year_id', 'start_date']);
        });

        Schema::create('grading_scales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., "Standard", "Advanced"
            $table->decimal('min_score', 5, 2); // e.g., 90.00
            $table->decimal('max_score', 5, 2); // e.g., 100.00
            $table->string('grade'); // e.g., "A", "A+", "Excellent"
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'name']);
            $table->index(['school_id', 'min_score']);
        });

        Schema::create('student_transcripts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->decimal('gpa', 5, 2)->nullable(); // Grade Point Average
            $table->enum('promotion_status', ['promoted', 'retained', 'graduated', 'withdrawn'])->nullable();
            $table->foreignId('promoted_to_class_id')->nullable()->constrained('school_classes')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'academic_year_id']);
            $table->index(['academic_year_id', 'promotion_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_transcripts');
        Schema::dropIfExists('grading_scales');
        Schema::dropIfExists('terms');
        Schema::dropIfExists('academic_years');
    }
};
