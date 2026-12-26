<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumnus;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\JobVacancy;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'active_jobs' => JobVacancy::active()->count(),
            'total_jobs' => JobVacancy::query()->count(),
            'total_alumni' => Alumnus::query()->count(),
            'public_alumni' => Alumnus::public()->count(),
            'total_news' => News::query()->count(),
            'total_announcements' => Announcement::query()->count(),
            'total_programs' => StudyProgram::query()->count(),
            'total_facilities' => Facility::query()->count(),
        ];

        $recentJobs = JobVacancy::query()->orderByDesc('id')->limit(5)->get();
        $recentAlumni = Alumnus::query()->with('studyProgram')->orderByDesc('id')->limit(5)->get();

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'recentJobs' => $recentJobs,
            'recentAlumni' => $recentAlumni,
        ]);
    }
}
