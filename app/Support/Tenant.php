<?php

namespace App\Support;

use App\Models\User;

class Tenant
{
    public static function schoolId(?User $user): ?int
    {
        if (! $user || $user->isSuperAdmin()) {
            return null;
        }

        return $user->school_id;
    }

    public static function abortIfNotSchool(?User $user, ?int $schoolId): void
    {
        $tenantSchoolId = self::schoolId($user);

        if ($tenantSchoolId && $schoolId !== $tenantSchoolId) {
            abort(404);
        }
    }
}
