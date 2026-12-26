<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobVacancyController extends Controller
{
    public const TYPES = [
        'Penuh Waktu',
        'Magang',
        'Paruh Waktu',
        'Kontrak',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedType = trim((string) $request->query('jenis', ''));

        if ($selectedType === 'Semua') {
            $selectedType = '';
        }

        $today = now()->toDateString();

        $jobs = JobVacancy::query()
            ->search($search)
            ->when($selectedType !== '', fn ($query) => $query->where('type', $selectedType))
            ->orderByRaw('CASE WHEN deadline IS NULL OR deadline >= ? THEN 0 ELSE 1 END', [$today])
            ->orderBy('deadline')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $totalAll = JobVacancy::query()->count();

        return view('jobs.index', [
            'jobs' => $jobs,
            'search' => $search,
            'selectedType' => $selectedType,
            'types' => self::TYPES,
            'totalAll' => $totalAll,
        ]);
    }

    public function show(JobVacancy $jobVacancy): View
    {
        return view('jobs.show', [
            'job' => $jobVacancy,
        ]);
    }
}
