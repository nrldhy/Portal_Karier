<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlumnusRequest;
use App\Models\Alumnus;
use App\Models\StudyProgram;
use App\Support\HandlesImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $editId = $request->query('edit');

        $alumni = Alumnus::query()
            ->with('studyProgram')
            ->search($search)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $studyPrograms = StudyProgram::query()->orderBy('name')->get();
        $editing = $editId ? Alumnus::query()->find($editId) : null;

        return view('admin.alumni.index', [
            'alumni' => $alumni,
            'studyPrograms' => $studyPrograms,
            'search' => $search,
            'editing' => $editing,
        ]);
    }

    public function store(AlumnusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_public'] = $request->boolean('is_public');
        $data['photo'] = $this->storePublicImage($request->file('photo'), 'alumni');

        Alumnus::query()->create($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('status', 'Data alumni berhasil ditambahkan.');
    }

    public function update(AlumnusRequest $request, Alumnus $alumnus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_public'] = $request->boolean('is_public');
        $data['photo'] = $this->storePublicImage($request->file('photo'), 'alumni', $alumnus->photo);

        $alumnus->update($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('status', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumnus $alumnus): RedirectResponse
    {
        $this->deletePublicImage($alumnus->photo);
        $alumnus->delete();

        return redirect()
            ->route('admin.alumni.index')
            ->with('status', 'Data alumni berhasil dihapus.');
    }
}
