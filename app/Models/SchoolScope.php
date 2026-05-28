<?php

namespace App\Models;

use App\Support\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class SchoolScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (auth()->check()) {
            $schoolId = Tenant::schoolId(auth()->user());

            if ($schoolId !== null) {
                $builder->where($model->getTable() . '.school_id', $schoolId);
            }
        }
    }
}
