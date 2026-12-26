<?php

namespace App\Http\Controllers;

use App\Models\Alumnus;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\JobVacancy;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::getAllKeyed();

        $missions = json_decode($settings['mission_items'] ?? '[]', true);
        if (! is_array($missions)) {
            $missions = [];
        }

        $news = News::query()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $announcements = Announcement::query()
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('id')
            ->get();

        $facilities = Facility::query()
            ->orderBy('id')
            ->get();

        $stats = [
            'active_jobs' => JobVacancy::active()->count(),
            'alumni_count' => Alumnus::public()->count(),
            'partner_count' => JobVacancy::query()->distinct()->count('company'),
        ];

        return view('home', [
            'settings' => $settings,
            'missions' => $missions,
            'news' => $news,
            'featuredNews' => $news->first(),
            'secondaryNews' => $news->slice(1),
            'announcements' => $announcements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'stats' => $stats,
        ]);
    }
}
