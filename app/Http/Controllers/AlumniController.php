<?php

namespace App\Http\Controllers;

use App\Models\Alumnus;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedProdi = trim((string) $request->query('prodi', ''));
        $selectedYear = trim((string) $request->query('tahun', ''));

        if ($selectedProdi === 'Semua') {
            $selectedProdi = '';
        }

        if ($selectedYear === 'Semua') {
            $selectedYear = '';
        }

        $alumni = Alumnus::query()
            ->with('studyProgram')
            ->public()
            ->search($search)
            ->when($selectedProdi !== '', function ($query) use ($selectedProdi) {
                if (ctype_digit($selectedProdi)) {
                    $query->where('study_program_id', (int) $selectedProdi);
                } else {
                    $query->whereHas('studyProgram', fn ($q) => $q->where('name', $selectedProdi));
                }
            })
            ->when($selectedYear !== '' && ctype_digit($selectedYear), function ($query) use ($selectedYear) {
                $query->where('graduation_year', (int) $selectedYear);
            })
            ->orderByDesc('graduation_year')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->get();

        $years = Alumnus::query()
            ->public()
            ->select('graduation_year')
            ->distinct()
            ->orderByDesc('graduation_year')
            ->pluck('graduation_year');

        return view('alumni.index', [
            'alumni' => $alumni,
            'studyPrograms' => $studyPrograms,
            'years' => $years,
            'search' => $search,
            'selectedProdi' => $selectedProdi,
            'selectedYear' => $selectedYear,
        ]);
    }
}
