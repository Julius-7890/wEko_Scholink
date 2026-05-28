<?php

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\FeePayment;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;

it('creates records for attendance exams results and fee payments', function () {
    $user = User::factory()->create();
    $class = SchoolClass::create([
        'name' => 'Grade 4',
        'section' => 'A',
        'class_teacher' => 'Teacher One',
        'capacity' => 30,
    ]);
    $student = Student::create([
        'student_id' => 'STU-100',
        'first_name' => 'Martha',
        'last_name' => 'Jones',
        'gender' => 'Female',
        'date_of_birth' => '2014-04-10',
        'class_id' => $class->id,
    ]);
    $teacher = Teacher::create([
        'teacher_id' => 'TCH-100',
        'first_name' => 'Nora',
        'last_name' => 'Cole',
        'gender' => 'Female',
        'qualification' => 'B.Ed',
        'subject_specialty' => 'Science',
        'salary' => 3000,
    ]);
    $subject = Subject::create([
        'name' => 'Science',
        'code' => 'SCI-100',
        'teacher_id' => $teacher->id,
        'class_id' => $class->id,
        'credit' => 2,
    ]);

    $this->actingAs($user)->post(route('attendances.store'), [
        'student_id' => $student->id,
        'school_class_id' => $class->id,
        'attendance_date' => '2026-05-19',
        'status' => 'Present',
    ])->assertRedirect(route('attendances.index'));

    $this->actingAs($user)->post(route('exams.store'), [
        'name' => 'Midterm',
        'subject_id' => $subject->id,
        'school_class_id' => $class->id,
        'exam_date' => '2026-06-01',
        'total_marks' => 100,
    ])->assertRedirect(route('exams.index'));

    $exam = Exam::firstOrFail();

    $this->actingAs($user)->post(route('results.store'), [
        'student_id' => $student->id,
        'exam_id' => $exam->id,
        'marks_obtained' => 88,
        'grade' => 'A',
    ])->assertRedirect(route('results.index'));

    $this->actingAs($user)->post(route('fee-payments.store'), [
        'student_id' => $student->id,
        'amount' => 150,
        'payment_date' => '2026-05-19',
        'category' => 'Tuition',
        'status' => 'Paid',
        'reference' => 'PAY-100',
    ])->assertRedirect(route('fee-payments.index'));

    expect(Attendance::count())->toBe(1)
        ->and(Exam::count())->toBe(1)
        ->and(Result::count())->toBe(1)
        ->and(FeePayment::count())->toBe(1);
});

it('renders the dashboard without copied template navigation in the top bar', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Attendance Records')
        ->assertSee('Fee Payments')
        ->assertDontSee('UI Kits')
        ->assertDontSee('Navigation Levels');
});
