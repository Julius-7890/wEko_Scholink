<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSchoolAdmin();
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        return $user->school_id === $auditLog->school_id && $user->isSchoolAdmin();
    }
}
