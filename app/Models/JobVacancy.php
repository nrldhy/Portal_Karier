<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    use HasFactory;

    protected $table = 'job_vacancies';

    protected $fillable = [
        'title',
        'company',
        'location',
        'type',
        'description',
        'apply_url',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereNull('deadline')
                ->orWhereDate('deadline', '>=', now()->toDateString());
        });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.mb_strtolower($term, 'UTF-8').'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->whereRaw('LOWER(title) LIKE ?', [$like])
                ->orWhereRaw('LOWER(company) LIKE ?', [$like])
                ->orWhereRaw('LOWER(location) LIKE ?', [$like]);
        });
    }

    public function isOpen(): bool
    {
        if ($this->deadline === null) {
            return true;
        }

        return $this->deadline->greaterThanOrEqualTo(now()->startOfDay());
    }

    public function statusLabel(): string
    {
        return $this->isOpen() ? 'Dibuka' : 'Ditutup';
    }

    public function typeBadgeVariant(): string
    {
        return match ($this->type) {
            'Magang' => 'accent',
            'Paruh Waktu' => 'success',
            'Kontrak' => 'warning',
            default => 'primary',
        };
    }
}
