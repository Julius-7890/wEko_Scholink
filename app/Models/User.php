<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Auditable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Auditable, HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PRINCIPAL = 'principal';
    public const ROLE_REGISTRAR = 'registrar';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_STUDENT = 'student';
    public const ROLE_PARENT = 'parent';
    public const ROLE_STAFF = 'staff';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_ADMIN => 'School Admin',
        self::ROLE_PRINCIPAL => 'Administrator/Principal',
        self::ROLE_REGISTRAR => 'Registrar',
        self::ROLE_TEACHER => 'Teacher',
        self::ROLE_STUDENT => 'Student',
        self::ROLE_PARENT => 'Parent',
        self::ROLE_STAFF => 'Staff',
    ];

    public const DEFAULT_PORTAL_PASSWORD = 'weko@ghi2021';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'login_id',
        'password',
        'role',
        'school_id',
        'super_admin_id',
        'is_active',
        'password_changed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN && $this->school_id === null;
    }

    public function isSchoolAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_PRINCIPAL, self::ROLE_REGISTRAR], true);
    }

    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst(str_replace('_', ' ', $this->role));
    }

    public function dashboardRoute(): string
    {
        if ($this->isSuperAdmin()) {
            return 'super-admin.dashboard';
        }

        if ($this->role === self::ROLE_TEACHER) {
            return 'teacher.dashboard';
        }

        if ($this->role === self::ROLE_STUDENT) {
            return 'student.dashboard';
        }

        if ($this->role === self::ROLE_PARENT) {
            return 'parent.dashboard';
        }

        if ($this->role === self::ROLE_REGISTRAR) {
            return 'registrar.dashboard';
        }

        return 'dashboard';
    }

    // Scopes for filtering super admin vs school users
    public function scopeSuperAdminsOnly($query)
    {
        return $query->whereNotNull('super_admin_id')->whereNull('school_id');
    }

    public function scopeSchoolUsers($query)
    {
        return $query->whereNotNull('school_id')->whereNull('super_admin_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForSchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function parentProfile()
    {
        return $this->hasOne(SchoolParent::class);
    }

    public function staffProfile()
    {
        return $this->hasOne(Staff::class);
    }

    public function notificationPreference()
    {
        return $this->hasOne(NotificationPreference::class);
    }
}
