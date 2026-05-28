<?php

namespace App\Models\Traits;

use App\Models\SchoolScope;

trait HasSchoolScope
{
    protected static function bootHasSchoolScope(): void
    {
        static::addGlobalScope(new SchoolScope());
    }
}
