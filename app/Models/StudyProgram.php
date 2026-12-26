<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'degree',
        'faculty',
        'accreditation',
        'description',
    ];

    public function alumni(): HasMany
    {
        return $this->hasMany(Alumnus::class, 'study_program_id');
    }
}
