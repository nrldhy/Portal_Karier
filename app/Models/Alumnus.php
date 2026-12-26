<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumnus extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'name',
        'study_program_id',
        'graduation_year',
        'occupation',
        'company',
        'photo',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'is_public' => 'boolean',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.mb_strtolower($term, 'UTF-8').'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(occupation) LIKE ?', [$like])
                ->orWhereRaw('LOWER(company) LIKE ?', [$like]);
        });
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name)) ?: [];
        $letters = array_slice($words, 0, 2);

        return mb_strtoupper(implode('', array_map(fn ($w) => mb_substr($w, 0, 1), $letters)));
    }
}
