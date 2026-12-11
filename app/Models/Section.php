<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    protected $fillable = [
        'department_id',
        'program_id',
        'name',
        'academic_year',
        'semester',
    ];

    /*
    |--------------------------------------------------------------------------
    | Section belongs to Department
    |--------------------------------------------------------------------------
    */

    public function department(): BelongsTo
    {
        return $this->belongsTo(
            Department::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Section belongs to Program
    |--------------------------------------------------------------------------
    */

    public function program(): BelongsTo
    {
        return $this->belongsTo(
            Program::class
        );
    }
}