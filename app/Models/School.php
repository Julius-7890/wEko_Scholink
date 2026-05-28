<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    public const PACKAGE_BASIC = 'basic';
    public const PACKAGE_STANDARD = 'standard';
    public const PACKAGE_EXPRESS = 'express';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_SUSPENDED = 'suspended';

    public const PACKAGES = [
        self::PACKAGE_BASIC => 'Basic',
        self::PACKAGE_STANDARD => 'Standard',
        self::PACKAGE_EXPRESS => 'Express',
    ];

    public const PACKAGE_FEATURES = [
        self::PACKAGE_BASIC => ['Students', 'Classes', 'Attendance'],
        self::PACKAGE_STANDARD => ['Students', 'Classes', 'Attendance', 'Results', 'Fee Payments'],
        self::PACKAGE_EXPRESS => ['Students', 'Classes', 'Attendance', 'Results', 'Fee Payments', 'Payroll', 'Parent Portal'],
    ];

    public const FEATURE_STUDENTS = 'students';
    public const FEATURE_CLASSES = 'classes';
    public const FEATURE_ATTENDANCE = 'attendance';
    public const FEATURE_RESULTS = 'results';
    public const FEATURE_FEES = 'fees';
    public const FEATURE_PAYROLL = 'payroll';
    public const FEATURE_PARENT_PORTAL = 'parent_portal';

    public const PACKAGE_FEATURE_KEYS = [
        self::PACKAGE_BASIC => [
            self::FEATURE_STUDENTS,
            self::FEATURE_CLASSES,
            self::FEATURE_ATTENDANCE,
        ],
        self::PACKAGE_STANDARD => [
            self::FEATURE_STUDENTS,
            self::FEATURE_CLASSES,
            self::FEATURE_ATTENDANCE,
            self::FEATURE_RESULTS,
            self::FEATURE_FEES,
        ],
        self::PACKAGE_EXPRESS => [
            self::FEATURE_STUDENTS,
            self::FEATURE_CLASSES,
            self::FEATURE_ATTENDANCE,
            self::FEATURE_RESULTS,
            self::FEATURE_FEES,
            self::FEATURE_PAYROLL,
            self::FEATURE_PARENT_PORTAL,
        ],
    ];

    protected $fillable = [
        'name',
        'school_code',
        'alias',
        'logo',
        'email',
        'admin_email',
        'phone',
        'address',
        'principal_name',
        'package',
        'status',
        'portal_url',
        'subscription_started_at',
        'subscription_ends_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'subscription_started_at' => 'date',
            'subscription_ends_at' => 'date',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeByCode($query, $code)
    {
        return $query->where('school_code', $code);
    }

    public function classes()
    {
        return $this->hasMany(SchoolClass::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }

    public function parents()
    {
        return $this->hasMany(SchoolParent::class);
    }

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function academicYears()
    {
        return $this->hasMany(AcademicYear::class);
    }

    public static function defaultClassOptions(): array
    {
        $classes = [
            ['name' => 'Nursery', 'section' => null, 'code' => 'NUR'],
            ['name' => 'ABC', 'section' => null, 'code' => 'ABC'],
            ['name' => 'KG-I', 'section' => null, 'code' => 'KG1'],
            ['name' => 'KG-II', 'section' => null, 'code' => 'KG2'],
        ];

        foreach (range(1, 12) as $grade) {
            foreach (['A', 'B'] as $section) {
                $classes[] = [
                    'name' => 'Grade ' . $grade,
                    'section' => $section,
                    'code' => 'GR-' . str_pad((string) $grade, 2, '0', STR_PAD_LEFT) . '-' . $section,
                ];
            }
        }

        return $classes;
    }

    public function packageLabel(): string
    {
        return self::PACKAGES[$this->package] ?? ucfirst($this->package);
    }

    public function allowsFeature(string $feature): bool
    {
        return in_array($feature, self::PACKAGE_FEATURE_KEYS[$this->package] ?? [], true);
    }
}
