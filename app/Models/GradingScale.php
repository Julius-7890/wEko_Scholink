<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradingScale extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'name',
        'min_score',
        'max_score',
        'grade',
        'description',
    ];

    protected static function booted(): void
    {
        parent::booted();
        static::addGlobalScope(new SchoolScope());
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
