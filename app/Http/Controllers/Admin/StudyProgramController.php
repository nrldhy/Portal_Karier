<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $editId = $request->query('edit');

        $studyPrograms = StudyProgram::query()
            ->withCount('alumni')
            ->orderBy('name')
            ->paginate(10);

        $editing = $editId ? StudyProgram::query()->find($editId) : null;

        return view('admin.study-programs.index', [
            'studyPrograms' => $studyPrograms,
            'editing' => $editing,
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::query()->create($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        if ($studyProgram->alumni()->exists()) {
            return redirect()
                ->route('admin.study-programs.index')
                ->withErrors([
                    'study_program' => "Program studi \"{$studyProgram->name}\" tidak dapat dihapus karena masih memiliki data alumni.",
                ]);
        }

        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
