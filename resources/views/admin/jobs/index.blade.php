@extends('layouts.admin')

@section('title', 'Kelola Lowongan')
@section('page_title', 'Kelola Lowongan')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <!-- Tabel Data Lowongan (7 col) -->
        <section class="xl:col-span-7 flex flex-col gap-gutter-sm min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">Tabel Data Lowongan</h2>
                <form action="{{ route('admin.jobs.index') }}" method="get" class="relative flex items-center w-full sm:w-64">
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari lowongan..."
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-9 pr-3 py-2 text-body-md text-light-on-surface"
                    >
                </form>
            </div>

            <div class="w-full bg-light-surface rounded-md border border-light-outline-variant overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Posisi</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Perusahaan</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Jenis</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Batas</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Status</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($jobs as $job)
                                <tr class="hover:bg-light-surface-container-low">
                                    <td class="px-4 py-3 text-body-md font-semibold text-light-on-surface">{{ $job->title }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $job->company }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $job->type }}</td>
                                    <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ $job->deadline ? $job->deadline->format('Y-m-d') : '—' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-badge :variant="$job->isOpen() ? 'success' : 'neutral'">{{ $job->statusLabel() }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('admin.jobs.index', ['edit' => $job->id]) }}" class="text-label-md text-light-primary hover:underline">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.jobs.destroy', $job)" :label="$job->title" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-body-md text-light-on-surface-variant text-center">Belum ada data lowongan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($jobs->hasPages())
                <div class="pt-gutter-xs">{{ $jobs->links() }}</div>
            @endif
        </section>

        <!-- Form Tambah / Ubah Lowongan (5 col) -->
        <section class="xl:col-span-5 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">
                    {{ $editing ? 'Ubah Lowongan' : 'Tambah Lowongan' }}
                </h2>
                <x-badge :variant="$editing ? 'primary' : 'accent'">
                    {{ $editing ? 'Mode Ubah' : 'Mode Tambah' }}
                </x-badge>
            </div>

            <form
                action="{{ $editing ? route('admin.jobs.update', $editing) : route('admin.jobs.store') }}"
                method="post"
                class="flex flex-col gap-gutter-md"
            >
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Posisi Lowongan</span>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $editing?->title) }}"
                        required
                        placeholder="Contoh: Analis Sistem Junior"
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                    >
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Nama Perusahaan</span>
                        <input
                            type="text"
                            name="company"
                            value="{{ old('company', $editing?->company) }}"
                            required
                            placeholder="Contoh: PT Karya Teknologi"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Lokasi Penempatan</span>
                        <input
                            type="text"
                            name="location"
                            value="{{ old('location', $editing?->location) }}"
                            required
                            placeholder="Contoh: Jakarta Selatan"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Jenis Kerja</span>
                        <select
                            name="type"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                            @foreach (['Penuh Waktu', 'Magang', 'Paruh Waktu', 'Kontrak'] as $type)
                                <option value="{{ $type }}" @selected(old('type', $editing?->type) === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Batas Lamaran</span>
                        <input
                            type="date"
                            name="deadline"
                            value="{{ old('deadline', $editing?->deadline?->format('Y-m-d')) }}"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Tautan Lamaran (Opsional)</span>
                    <input
                        type="url"
                        name="apply_url"
                        value="{{ old('apply_url', $editing?->apply_url) }}"
                        placeholder="https://karier.contoh-nusantara.id/..."
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                    >
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Deskripsi Pekerjaan</span>
                    <textarea
                        name="description"
                        rows="4"
                        required
                        placeholder="Ringkasan tanggung jawab dan kualifikasi utama..."
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                    >{{ old('description', $editing?->description) }}</textarea>
                </label>

                <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                    @if ($editing)
                        <a href="{{ route('admin.jobs.index') }}" class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                            Batal
                        </a>
                    @endif
                    <button type="submit" class="px-5 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Lowongan' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
