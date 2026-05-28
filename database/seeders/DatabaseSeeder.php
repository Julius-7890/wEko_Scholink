<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user for login
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample teachers
        Teacher::create([
            'teacher_id' => 'TCH001',
            'first_name' => 'John',
            'last_name' => 'Smith',
            'gender' => 'Male',
            'email' => 'john.smith@school.com',
            'phone' => '555-0101',
            'qualification' => 'B.A. in Mathematics',
            'subject_specialty' => 'Mathematics',
            'salary' => 45000.00,
            'address' => '123 Oak Street, Springfield',
        ]);

        Teacher::create([
            'teacher_id' => 'TCH002',
            'first_name' => 'Sarah',
            'last_name' => 'Johnson',
            'gender' => 'Female',
            'email' => 'sarah.johnson@school.com',
            'phone' => '555-0102',
            'qualification' => 'B.S. in English Literature',
            'subject_specialty' => 'English',
            'salary' => 43000.00,
            'address' => '456 Elm Avenue, Shelbyville',
        ]);

        Teacher::create([
            'teacher_id' => 'TCH003',
            'first_name' => 'Michael',
            'last_name' => 'Brown',
            'gender' => 'Male',
            'email' => 'michael.brown@school.com',
            'phone' => '555-0103',
            'qualification' => 'B.S. in Biology',
            'subject_specialty' => 'Science',
            'salary' => 44000.00,
            'address' => '789 Pine Road, Capital City',
        ]);

        // Create sample classes
        SchoolClass::create([
            'name' => 'Class 10-A',
            'section' => 'A',
            'class_teacher' => 'John Smith',
            'capacity' => 30,
            'description' => 'Advanced Mathematics Class',
        ]);

        SchoolClass::create([
            'name' => 'Class 10-B',
            'section' => 'B',
            'class_teacher' => 'Sarah Johnson',
            'capacity' => 28,
            'description' => 'English Language Arts',
        ]);

        SchoolClass::create([
            'name' => 'Class 10-C',
            'section' => 'C',
            'class_teacher' => 'Michael Brown',
            'capacity' => 32,
            'description' => 'Biology and Life Sciences',
        ]);

        // Create sample students
        Student::create([
            'student_id' => 'STU001',
            'first_name' => 'Emma',
            'last_name' => 'Davis',
            'gender' => 'Female',
            'date_of_birth' => '2010-05-15',
            'email' => 'emma.davis@student.school.com',
            'phone' => '555-0201',
            'address' => '321 Student Lane, Springfield',
            'class' => 'A',
            'guardian_name' => 'Robert Davis',
            'guardian_phone' => '555-1001',
        ]);

        Student::create([
            'student_id' => 'STU002',
            'first_name' => 'Oliver',
            'last_name' => 'Wilson',
            'gender' => 'Male',
            'date_of_birth' => '2010-08-22',
            'email' => 'oliver.wilson@student.school.com',
            'phone' => '555-0202',
            'address' => '654 Youth Road, Shelbyville',
            'class' => 'A',
            'guardian_name' => 'Margaret Wilson',
            'guardian_phone' => '555-1002',
        ]);

        Student::create([
            'student_id' => 'STU003',
            'first_name' => 'Sophia',
            'last_name' => 'Taylor',
            'gender' => 'Female',
            'date_of_birth' => '2010-03-10',
            'email' => 'sophia.taylor@student.school.com',
            'phone' => '555-0203',
            'address' => '987 Scholar Street, Capital City',
            'class' => 'B',
            'guardian_name' => 'James Taylor',
            'guardian_phone' => '555-1003',
        ]);

        Student::create([
            'student_id' => 'STU004',
            'first_name' => 'Noah',
            'last_name' => 'Anderson',
            'gender' => 'Male',
            'date_of_birth' => '2010-11-30',
            'email' => 'noah.anderson@student.school.com',
            'phone' => '555-0204',
            'address' => '246 Education Avenue, Springfield',
            'class' => 'C',
            'guardian_name' => 'Patricia Anderson',
            'guardian_phone' => '555-1004',
        ]);

        Student::create([
            'student_id' => 'STU005',
            'first_name' => 'Ava',
            'last_name' => 'Martinez',
            'gender' => 'Female',
            'date_of_birth' => '2010-06-18',
            'email' => 'ava.martinez@student.school.com',
            'phone' => '555-0205',
            'address' => '135 Learning Boulevard, Shelbyville',
            'class' => 'B',
            'guardian_name' => 'Carlos Martinez',
            'guardian_phone' => '555-1005',
        ]);
    }
}
