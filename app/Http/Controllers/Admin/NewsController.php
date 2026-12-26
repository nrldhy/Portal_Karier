<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\HandlesImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $editId = $request->query('edit');

        $news = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        $editing = $editId ? News::query()->find($editId) : null;

        return view('admin.news.index', [
            'news' => $news,
            'editing' => $editing,
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title']);
        $data['published_at'] = $data['published_at'] ?? now();
        $data['image'] = $this->storePublicImage($request->file('image'), 'news');

        News::query()->create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        if ($news->title !== $data['title']) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $news->id);
        }
        $data['image'] = $this->storePublicImage($request->file('image'), 'news', $news->image);

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deletePublicImage($news->image);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $counter = 1;

        while (
            News::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
