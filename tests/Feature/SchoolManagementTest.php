<?php

use App\Models\SchoolClass;
use App\Models\School;
use App\Models\SchoolParent;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Exam;
use App\Models\FeePayment;
use App\Models\Result;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

it('renders the student create form with classes', function () {
    $user = User::factory()->create();
    $class = SchoolClass::create([
        'name' => 'Grade 1',
        'section' => 'A',
        'class_teacher' => 'Ms. Johnson',
        'capacity' => 35,
    ]);

    $this->actingAs($user)
        ->get(route('students.create'))
        ->assertOk()
        ->assertSee('Student ID')
        ->assertSee($class->name);
});

it('creates a student assigned to a class', function () {
    $user = User::factory()->create();
    $class = SchoolClass::create([
        'name' => 'Grade 2',
        'section' => 'B',
        'class_teacher' => 'Mr. Cole',
        'capacity' => 40,
    ]);

    $this->actingAs($user)
        ->post(route('students.store'), [
            'student_id' => 'STU-001',
            'first_name' => 'Amara',
            'last_name' => 'Brown',
            'gender' => 'Female',
            'date_of_birth' => '2015-09-12',
            'email' => 'amara@example.com',
            'phone' => '555-0101',
            'address' => '12 Main Street',
            'class_id' => $class->id,
            'guardian_name' => 'Kofi Brown',
            'guardian_phone' => '555-0102',
        ])
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'student_id' => 'STU-001',
        'class_id' => $class->id,
    ]);
});

it('auto creates student and parent portal accounts with login ids', function () {
    $school = School::create([
        'name' => 'Academy of Hope',
        'alias' => 'AOH',
        'package' => School::PACKAGE_STANDARD,
    ]);
    $class = SchoolClass::create([
        'school_id' => $school->id,
        'name' => 'Grade 10',
        'section' => 'A',
        'code' => 'GR-10-A',
        'capacity' => 40,
    ]);
    $admin = User::factory()->create(['school_id' => $school->id, 'role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->post(route('students.store'), [
            'student_id' => '001',
            'first_name' => 'Martha',
            'last_name' => 'Cole',
            'gender' => 'Female',
            'date_of_birth' => '2014-01-01',
            'class_id' => $class->id,
            'guardian_name' => 'Grace Cole',
            'guardian_email' => 'grace@example.com',
            'guardian_phone' => '0777000000',
            'guardian_relationship' => 'Mother',
        ])
        ->assertRedirect(route('students.index'));

    $student = Student::with(['user', 'parents.user'])->firstOrFail();
    $parent = SchoolParent::firstOrFail();

    expect($student->school_id)->toBe($school->id)
        ->and($student->user->login_id)->toBe('AOH-GR-10-001')
        ->and($student->parents)->toHaveCount(1)
        ->and($parent->parent_id)->toBe('AOH-P/G-00-001')
        ->and(Hash::check(User::DEFAULT_PORTAL_PASSWORD, $student->user->password))->toBeTrue()
        ->and(Hash::check(User::DEFAULT_PORTAL_PASSWORD, $parent->user->password))->toBeTrue();

    $this->post(route('login'), [
        'email' => 'AOH-GR-10-001',
        'password' => User::DEFAULT_PORTAL_PASSWORD,
    ])->assertRedirect(route('student.dashboard', absolute: false));
});

it('renders student and parent portal dashboards', function () {
    $school = School::create([
        'name' => 'Portal School',
        'alias' => 'PSH',
        'package' => School::PACKAGE_STANDARD,
        'status' => School::STATUS_ACTIVE,
    ]);
    $class = SchoolClass::create([
        'school_id' => $school->id,
        'name' => 'Grade 5',
        'section' => 'A',
        'code' => 'GR-05-A',
    ]);
    $registrar = User::factory()->create([
        'role' => User::ROLE_REGISTRAR,
        'school_id' => $school->id,
    ]);

    $this->actingAs($registrar)
        ->post(route('students.store'), [
            'student_id' => '101',
            'first_name' => 'Martha',
            'last_name' => 'Cole',
            'gender' => 'Female',
            'date_of_birth' => '2014-01-01',
            'class_id' => $class->id,
            'guardian_name' => 'Grace Cole',
            'guardian_email' => 'grace.portal@example.test',
            'guardian_relationship' => 'Mother',
        ]);

    $student = Student::where('student_id', '101')->firstOrFail();
    $parent = SchoolParent::where('email', 'grace.portal@example.test')->firstOrFail();

    $this->actingAs($student->user)
        ->get(route('student.dashboard'))
        ->assertOk()
        ->assertSee('Student Portal')
        ->assertSee('Martha Cole');

    $this->actingAs($parent->user)
        ->get(route('parent.dashboard'))
        ->assertOk()
        ->assertSee('Parent Portal')
        ->assertSee('Grace Cole')
        ->assertSee('Martha Cole');
});

it('reuses an existing parent portal when another student uses the same guardian email', function () {
    $school = School::create([
        'name' => 'Academy of Hope',
        'alias' => 'AOH',
        'package' => School::PACKAGE_STANDARD,
        'status' => School::STATUS_ACTIVE,
    ]);
    $class = SchoolClass::create([
        'school_id' => $school->id,
        'name' => 'Grade 10',
        'section' => 'A',
        'code' => 'GR-10-A',
    ]);
    $registrar = User::factory()->create([
        'role' => User::ROLE_REGISTRAR,
        'school_id' => $school->id,
    ]);

    $payload = [
        'first_name' => 'Musu',
        'last_name' => 'Williams',
        'gender' => 'Female',
        'date_of_birth' => '2014-01-01',
        'class_id' => $class->id,
        'guardian_name' => 'Musu K. Williams',
        'guardian_email' => 'williamsmusuk@gmail.com',
        'guardian_phone' => '0777000000',
        'guardian_relationship' => 'Mother',
    ];

    $this->actingAs($registrar)
        ->post(route('students.store'), $payload + ['student_id' => '001'])
        ->assertRedirect(route('students.index'));

    $this->actingAs($registrar)
        ->post(route('students.store'), $payload + [
            'student_id' => '002',
            'first_name' => 'Korto',
        ])
        ->assertRedirect(route('students.index'));

    $parentUser = User::where('email', 'williamsmusuk@gmail.com')->firstOrFail();
    $parent = SchoolParent::where('user_id', $parentUser->id)->firstOrFail();

    expect(User::where('email', 'williamsmusuk@gmail.com')->count())->toBe(1)
        ->and($parent->students)->toHaveCount(2);
});

it('falls back to a portal email when the guardian email belongs to a non-parent account', function () {
    $school = School::create([
        'name' => 'Academy of Hope',
        'alias' => 'AOH',
        'package' => School::PACKAGE_STANDARD,
        'status' => School::STATUS_ACTIVE,
    ]);
    $class = SchoolClass::create([
        'school_id' => $school->id,
        'name' => 'Grade 10',
        'section' => 'A',
        'code' => 'GR-10-A',
    ]);
    $registrar = User::factory()->create([
        'role' => User::ROLE_REGISTRAR,
        'school_id' => $school->id,
    ]);
    User::factory()->create([
        'role' => User::ROLE_TEACHER,
        'school_id' => $school->id,
        'email' => 'williamsmusuk@gmail.com',
    ]);

    $this->actingAs($registrar)
        ->post(route('students.store'), [
            'student_id' => '002',
            'first_name' => 'Musu',
            'last_name' => 'Williams',
            'gender' => 'Female',
            'date_of_birth' => '2014-01-01',
            'class_id' => $class->id,
            'guardian_name' => 'Musu K. Williams',
            'guardian_email' => 'williamsmusuk@gmail.com',
            'guardian_phone' => '0777000000',
            'guardian_relationship' => 'Mother',
        ])
        ->assertRedirect(route('students.index'));

    $parent = SchoolParent::where('email', 'williamsmusuk@gmail.com')->firstOrFail();

    expect($parent->user->role)->toBe(User::ROLE_PARENT)
        ->and($parent->user->email)->toBe('aoh-p/g-00-001@portal.local');
});

it('renders printable grade sheets and payment receipts', function () {
    $user = User::factory()->create();
    $student = Student::create([
        'student_id' => 'STU-PDF',
        'first_name' => 'Print',
        'last_name' => 'Ready',
        'gender' => 'Male',
        'date_of_birth' => '2012-01-01',
    ]);
    $exam = Exam::create([
        'name' => 'First Term',
        'exam_date' => '2026-05-01',
        'total_marks' => 100,
    ]);
    Result::create([
        'student_id' => $student->id,
        'exam_id' => $exam->id,
        'marks_obtained' => 88,
        'grade' => 'A',
    ]);
    $payment = FeePayment::create([
        'student_id' => $student->id,
        'amount' => 150,
        'payment_date' => '2026-05-20',
        'category' => 'Tuition',
        'status' => 'Paid',
        'payment_method' => 'Orange Money',
        'payer_name' => 'Parent One',
        'payer_phone' => '0777000000',
        'reference' => 'RCPT-001',
    ]);

    $this->actingAs($user)
        ->get(route('students.grade-sheet', $student))
        ->assertOk()
        ->assertSee('Print / Save to PDF')
        ->assertSee('First Term');

    $this->actingAs($user)
        ->get(route('fee-payments.receipt', $payment))
        ->assertOk()
        ->assertSee('Payment Receipt')
        ->assertSee('Orange Money')
        ->assertSee('0777000000')
        ->assertSee('RCPT-001');
});

it('blocks suspended schools and package restricted features', function () {
    $suspendedSchool = School::create([
        'name' => 'Suspended School',
        'alias' => 'SUS',
        'package' => School::PACKAGE_STANDARD,
        'status' => School::STATUS_SUSPENDED,
    ]);
    $suspendedAdmin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'school_id' => $suspendedSchool->id,
    ]);

    $this->actingAs($suspendedAdmin)
        ->get(route('dashboard'))
        ->assertForbidden();

    $basicSchool = School::create([
        'name' => 'Basic School',
        'alias' => 'BSC',
        'package' => School::PACKAGE_BASIC,
    ]);
    $basicAdmin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'school_id' => $basicSchool->id,
    ]);

    $this->actingAs($basicAdmin)
        ->get(route('fee-payments.index'))
        ->assertForbidden();
});

it('records Liberia payment method details', function () {
    $user = User::factory()->create();
    $student = Student::create([
        'student_id' => 'STU-LBR',
        'first_name' => 'Liberia',
        'last_name' => 'Payment',
        'gender' => 'Female',
        'date_of_birth' => '2015-01-01',
    ]);

    $this->actingAs($user)
        ->post(route('fee-payments.store'), [
            'student_id' => $student->id,
            'amount' => 50,
            'payment_date' => '2026-05-20',
            'category' => 'Tuition',
            'status' => 'Paid',
            'payment_method' => 'MTN Mobile Money',
            'payer_name' => 'Mary Parent',
            'payer_phone' => '0888000000',
        ])
        ->assertRedirect(route('fee-payments.index'));

    $this->assertDatabaseHas('fee_payments', [
        'student_id' => $student->id,
        'payment_method' => 'MTN Mobile Money',
        'payer_phone' => '0888000000',
    ]);
});

it('routes teachers to the teacher portal', function () {
    $school = School::create([
        'name' => 'Teacher School',
        'alias' => 'TSC',
        'package' => School::PACKAGE_STANDARD,
    ]);
    $teacherUser = User::factory()->create([
        'role' => User::ROLE_TEACHER,
        'school_id' => $school->id,
        'email' => 'teacher.portal@example.com',
        'password' => bcrypt('password'),
    ]);
    $teacher = Teacher::create([
        'school_id' => $school->id,
        'user_id' => $teacherUser->id,
        'teacher_id' => 'TCH-PORTAL',
        'first_name' => 'Tina',
        'last_name' => 'Teacher',
        'gender' => 'Female',
        'email' => $teacherUser->email,
    ]);
    $class = SchoolClass::create([
        'school_id' => $school->id,
        'name' => 'Grade 4',
        'section' => 'A',
        'code' => 'GR-04-A',
    ]);
    Subject::create([
        'name' => 'Science',
        'code' => 'SCI-PORTAL',
        'teacher_id' => $teacher->id,
        'class_id' => $class->id,
    ]);

    $this->post(route('login'), [
        'email' => $teacherUser->email,
        'password' => 'password',
    ])->assertRedirect(route('teacher.dashboard', absolute: false));

    $this->actingAs($teacherUser)
        ->get(route('dashboard'))
        ->assertRedirect(route('teacher.dashboard'));

    $this->actingAs($teacherUser)
        ->get(route('teacher.dashboard'))
        ->assertOk()
        ->assertSee('Teacher Portal')
        ->assertSee('Science')
        ->assertSee('Teacher School');
});

it('renders subject forms and stores subject relationships', function () {
    $user = User::factory()->create();
    $teacher = Teacher::create([
        'teacher_id' => 'TCH-001',
        'first_name' => 'Ellen',
        'last_name' => 'Smith',
        'gender' => 'Female',
        'email' => 'ellen@example.com',
        'qualification' => 'B.Ed',
        'subject_specialty' => 'Mathematics',
        'salary' => 2500,
    ]);
    $class = SchoolClass::create([
        'name' => 'Grade 3',
        'section' => 'C',
        'class_teacher' => 'Ellen Smith',
        'capacity' => 30,
    ]);

    $this->actingAs($user)
        ->get(route('subjects.create'))
        ->assertOk()
        ->assertSee('Ellen Smith')
        ->assertSee('Grade 3');

    $this->actingAs($user)
        ->post(route('subjects.store'), [
            'name' => 'Mathematics',
            'code' => 'MATH-101',
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'credit' => 3,
            'description' => 'Foundational math course.',
        ])
        ->assertRedirect(route('subjects.index'));

    $subject = Subject::firstOrFail();

    expect($subject->teacher_id)->toBe($teacher->id)
        ->and($subject->class_id)->toBe($class->id);

    $this->actingAs($user)
        ->get(route('subjects.edit', $subject))
        ->assertOk()
        ->assertSee('Ellen Smith')
        ->assertSee('Grade 3');
});

it('does not expose the removed template upload endpoint', function () {
    $this->get('/assets/assets/upload.php')->assertNotFound();
});

it('shows uploaded student and teacher photos on their detail pages', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $studentPhoto = tinyPngUpload('student.png');
    $teacherPhoto = tinyPngUpload('teacher.png');

    $this->actingAs($user)->post(route('students.store'), [
        'student_id' => 'STU-IMG',
        'first_name' => 'Photo',
        'last_name' => 'Student',
        'gender' => 'Female',
        'date_of_birth' => '2014-01-01',
        'photo' => $studentPhoto,
    ])->assertRedirect(route('students.index'));

    $student = Student::firstOrFail();

    $this->actingAs($user)
        ->get(route('students.show', $student))
        ->assertOk()
        ->assertSee('storage/' . $student->photo);

    $this->actingAs($user)->post(route('teachers.store'), [
        'teacher_id' => 'TCH-IMG',
        'first_name' => 'Photo',
        'last_name' => 'Teacher',
        'gender' => 'Male',
        'qualification' => 'B.Ed',
        'subject_specialty' => 'English',
        'salary' => 2000,
        'photo' => $teacherPhoto,
    ])->assertRedirect(route('teachers.index'));

    $teacher = Teacher::firstOrFail();

    $this->actingAs($user)
        ->get(route('teachers.show', $teacher))
        ->assertOk()
        ->assertSee('storage/' . $teacher->photo);
});

function tinyPngUpload(string $name): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'school-photo-');
    file_put_contents($path, base64_decode(
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
    ));

    return new UploadedFile($path, $name, 'image/png', null, true);
}

it('redirects to detail pages after updating core records', function () {
    $user = User::factory()->create();
    $class = SchoolClass::create([
        'name' => 'Grade 5',
        'section' => 'A',
        'class_teacher' => 'Old Teacher',
        'capacity' => 25,
    ]);
    $student = Student::create([
        'student_id' => 'STU-UPD',
        'first_name' => 'Old',
        'last_name' => 'Student',
        'gender' => 'Male',
        'date_of_birth' => '2013-01-01',
    ]);
    $teacher = Teacher::create([
        'teacher_id' => 'TCH-UPD',
        'first_name' => 'Old',
        'last_name' => 'Teacher',
        'gender' => 'Female',
        'qualification' => 'B.Ed',
        'subject_specialty' => 'Math',
        'salary' => 1500,
    ]);

    $this->actingAs($user)->put(route('classes.update', $class), [
        'name' => 'Grade 5 Updated',
        'section' => 'B',
        'class_teacher' => 'New Teacher',
        'capacity' => 28,
    ])->assertRedirect(route('classes.show', $class));

    $this->actingAs($user)->put(route('students.update', $student), [
        'student_id' => 'STU-UPD',
        'first_name' => 'New',
        'last_name' => 'Student',
        'gender' => 'Male',
        'date_of_birth' => '2013-01-01',
    ])->assertRedirect(route('students.show', $student));

    $this->actingAs($user)->put(route('teachers.update', $teacher), [
        'teacher_id' => 'TCH-UPD',
        'first_name' => 'New',
        'last_name' => 'Teacher',
        'gender' => 'Female',
        'qualification' => 'M.Ed',
        'subject_specialty' => 'Math',
        'salary' => 1800,
    ])->assertRedirect(route('teachers.show', $teacher));

    expect($class->fresh()->name)->toBe('Grade 5 Updated')
        ->and($student->fresh()->first_name)->toBe('New')
        ->and($teacher->fresh()->qualification)->toBe('M.Ed');
});

it('restricts tenant queries to the current school for non-super-admins', function () {
    $schoolA = School::create(['name' => 'Alpha School', 'alias' => 'ALP', 'package' => School::PACKAGE_STANDARD]);
    $schoolB = School::create(['name' => 'Beta School', 'alias' => 'BTA', 'package' => School::PACKAGE_STANDARD]);

    Student::create([
        'student_id' => 'ALP-001',
        'school_id' => $schoolA->id,
        'first_name' => 'Alpha',
        'last_name' => 'Student',
        'gender' => 'Male',
        'date_of_birth' => '2014-01-01',
    ]);

    Student::create([
        'student_id' => 'BTA-001',
        'school_id' => $schoolB->id,
        'first_name' => 'Beta',
        'last_name' => 'Student',
        'gender' => 'Female',
        'date_of_birth' => '2014-01-01',
    ]);

    $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'school_id' => $schoolA->id]);

    $this->actingAs($admin);

    expect(Student::count())->toBe(1);
});

it('allows super-admins to query across all schools', function () {
    $schoolA = School::create(['name' => 'Alpha School', 'alias' => 'ALP', 'package' => School::PACKAGE_STANDARD]);
    $schoolB = School::create(['name' => 'Beta School', 'alias' => 'BTA', 'package' => School::PACKAGE_STANDARD]);

    Student::create([
        'student_id' => 'ALP-001',
        'school_id' => $schoolA->id,
        'first_name' => 'Alpha',
        'last_name' => 'Student',
        'gender' => 'Male',
        'date_of_birth' => '2014-01-01',
    ]);

    Student::create([
        'student_id' => 'BTA-001',
        'school_id' => $schoolB->id,
        'first_name' => 'Beta',
        'last_name' => 'Student',
        'gender' => 'Female',
        'date_of_birth' => '2014-01-01',
    ]);

    $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

    $this->actingAs($superAdmin);

    expect(Student::count())->toBe(2);
});

it('lets school admins create registrar staff portals and registrar enrollments create family portals', function () {
    $school = School::create([
        'name' => 'Registrar School',
        'alias' => 'RGS',
        'package' => School::PACKAGE_STANDARD,
        'status' => School::STATUS_ACTIVE,
    ]);
    $class = SchoolClass::create([
        'school_id' => $school->id,
        'name' => 'Grade 7',
        'section' => 'A',
        'code' => 'GR-07-A',
    ]);
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'school_id' => $school->id,
    ]);

    $this->actingAs($admin)
        ->post(route('school-admin.staff.store'), [
            'name' => 'Rebecca Registrar',
            'email' => 'registrar@rgs.test',
            'role' => User::ROLE_REGISTRAR,
            'role_title' => 'Registrar',
            'department' => 'Admissions',
            'salary' => 350,
        ])
        ->assertRedirect(route('school-admin.staff.index'));

    $registrar = User::where('email', 'registrar@rgs.test')->firstOrFail();

    expect($registrar->login_id)->toBe('RGS-REG-00-001')
        ->and($registrar->role)->toBe(User::ROLE_REGISTRAR)
        ->and(Hash::check(User::DEFAULT_PORTAL_PASSWORD, $registrar->password))->toBeTrue()
        ->and(Staff::where('user_id', $registrar->id)->exists())->toBeTrue();

    $this->post(route('school-admin.login.store'), [
        'email' => $registrar->login_id,
        'password' => User::DEFAULT_PORTAL_PASSWORD,
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->actingAs($registrar)
        ->get(route('dashboard'))
        ->assertRedirect(route('registrar.dashboard'));

    $this->actingAs($registrar)
        ->get(route('registrar.dashboard'))
        ->assertOk()
        ->assertSee('Registrar Tasks');

    $this->actingAs($registrar)
        ->post(route('students.store'), [
            'student_id' => '007',
            'first_name' => 'Samuel',
            'last_name' => 'Toe',
            'gender' => 'Male',
            'date_of_birth' => '2015-03-10',
            'class_id' => $class->id,
            'guardian_name' => 'Sarah Toe',
            'guardian_email' => 'sarah.toe@example.test',
            'guardian_phone' => '0777111222',
            'guardian_relationship' => 'Mother',
        ])
        ->assertRedirect(route('students.index'));

    $student = Student::where('student_id', '007')->firstOrFail();
    $parent = SchoolParent::where('email', 'sarah.toe@example.test')->firstOrFail();

    expect($student->user->login_id)->toBe('RGS-GR-07-007')
        ->and($parent->user)->not->toBeNull()
        ->and($parent->user->role)->toBe(User::ROLE_PARENT)
        ->and(Hash::check(User::DEFAULT_PORTAL_PASSWORD, $parent->user->password))->toBeTrue();
});
