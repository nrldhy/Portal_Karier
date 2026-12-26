<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\HandlesImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $editId = $request->query('edit');

        $facilities = Facility::query()
            ->orderByDesc('id')
            ->paginate(10);

        $editing = $editId ? Facility::query()->find($editId) : null;

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'editing' => $editing,
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->storePublicImage($request->file('image'), 'facilities');

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->storePublicImage($request->file('image'), 'facilities', $facility->image);

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deletePublicImage($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
