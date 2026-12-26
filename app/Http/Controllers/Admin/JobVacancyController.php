<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JobVacancyRequest;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobVacancyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $editId = $request->query('edit');

        $jobs = JobVacancy::query()
            ->search($search)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $editing = $editId ? JobVacancy::query()->find($editId) : null;

        return view('admin.jobs.index', [
            'jobs' => $jobs,
            'search' => $search,
            'editing' => $editing,
        ]);
    }

    public function store(JobVacancyRequest $request): RedirectResponse
    {
        JobVacancy::query()->create($request->validated());

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Lowongan berhasil ditambahkan.');
    }

    public function update(JobVacancyRequest $request, JobVacancy $jobVacancy): RedirectResponse
    {
        $jobVacancy->update($request->validated());

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(JobVacancy $jobVacancy): RedirectResponse
    {
        $jobVacancy->delete();

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Lowongan berhasil dihapus.');
    }
}
