@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page_title', 'Kelola Berita')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <section class="xl:col-span-7 flex flex-col gap-gutter-sm min-w-0">
            <h2 class="font-headline text-headline-sm text-light-primary">Daftar Berita</h2>

            <div class="w-full bg-light-surface rounded-md border border-light-outline-variant overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Judul</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Kategori</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Terbit</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($news as $item)
                                <tr class="hover:bg-light-surface-container-low">
                                    <td class="px-4 py-3 text-body-md font-semibold text-light-on-surface">{{ $item->title }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $item->category ?: '—' }}</td>
                                    <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ $item->published_at?->format('Y-m-d') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('admin.news.index', ['edit' => $item->id]) }}" class="text-label-md text-light-primary hover:underline">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.news.destroy', $item)" :label="$item->title" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-body-md text-light-on-surface-variant text-center">Belum ada berita.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($news->hasPages())
                <div class="pt-gutter-xs">{{ $news->links() }}</div>
            @endif
        </section>

        <section class="xl:col-span-5 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">{{ $editing ? 'Ubah Berita' : 'Tambah Berita' }}</h2>
                <x-badge :variant="$editing ? 'primary' : 'accent'">{{ $editing ? 'Mode Ubah' : 'Mode Tambah' }}</x-badge>
            </div>

            <form
                action="{{ $editing ? route('admin.news.update', $editing) : route('admin.news.store') }}"
                method="post"
                enctype="multipart/form-data"
                class="flex flex-col gap-gutter-md"
            >
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Judul Berita</span>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $editing?->title) }}"
                        required
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Kategori (Opsional)</span>
                        <input
                            type="text"
                            name="category"
                            value="{{ old('category', $editing?->category) }}"
                            placeholder="Contoh: Agenda Utama"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                        >
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Tanggal Terbit</span>
                        <input
                            type="date"
                            name="published_at"
                            value="{{ old('published_at', $editing?->published_at?->format('Y-m-d') ?? date('Y-m-d')) }}"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                        >
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Gambar Berita (jpg, png, webp · maks. 2 MB)</span>
                    <input
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3 py-2 text-body-sm text-light-on-surface"
                    >
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Isi Berita</span>
                    <textarea
                        name="body"
                        rows="4"
                        required
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >{{ old('body', $editing?->body) }}</textarea>
                </label>

                <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                    @if ($editing)
                        <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant text-label-lg text-light-on-surface">Batal</a>
                    @endif
                    <button type="submit" class="px-5 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Berita' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
