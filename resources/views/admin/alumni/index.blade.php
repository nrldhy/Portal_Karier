@extends('layouts.admin')

@section('title', 'Kelola Alumni')
@section('page_title', 'Kelola Alumni')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <!-- Tabel Data Alumni (7 col) -->
        <section class="xl:col-span-7 flex flex-col gap-gutter-sm min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">Tabel Data Alumni</h2>
                <form action="{{ route('admin.alumni.index') }}" method="get" class="relative flex items-center w-full sm:w-64">
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari alumni..."
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-9 pr-3 py-2 text-body-md text-light-on-surface"
                    >
                </form>
            </div>

            <div class="w-full bg-light-surface rounded-md border border-light-outline-variant overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Nama Alumni</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Program Studi</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Lulus</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Direktori Publik</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($alumni as $item)
                                <tr class="hover:bg-light-surface-container-low">
                                    <td class="px-4 py-3 text-body-md font-semibold text-light-on-surface">{{ $item->name }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $item->studyProgram?->name }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant tabular-nums">{{ $item->graduation_year }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge :variant="$item->is_public ? 'success' : 'neutral'">
                                            {{ $item->is_public ? 'Publik' : 'Tersembunyi' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('admin.alumni.index', ['edit' => $item->id]) }}" class="text-label-md text-light-primary hover:underline">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.alumni.destroy', $item)" :label="$item->name" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-body-md text-light-on-surface-variant text-center">Belum ada data alumni.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($alumni->hasPages())
                <div class="pt-gutter-xs">{{ $alumni->links() }}</div>
            @endif
        </section>

        <!-- Form Tambah / Ubah Alumni (5 col) -->
        <section class="xl:col-span-5 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">
                    {{ $editing ? 'Ubah Alumni' : 'Tambah Alumni' }}
                </h2>
                <x-badge :variant="$editing ? 'primary' : 'accent'">
                    {{ $editing ? 'Mode Ubah' : 'Mode Tambah' }}
                </x-badge>
            </div>

            <form
                action="{{ $editing ? route('admin.alumni.update', $editing) : route('admin.alumni.store') }}"
                method="post"
                enctype="multipart/form-data"
                class="flex flex-col gap-gutter-md"
            >
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Nama Lengkap</span>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $editing?->name) }}"
                        required
                        placeholder="Contoh: Nadia Putri Utami"
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                    >
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Program Studi</span>
                        <select
                            name="study_program_id"
                            required
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                            @foreach ($studyPrograms as $program)
                                <option
                                    value="{{ $program->id }}"
                                    @selected((string) old('study_program_id', $editing?->study_program_id) === (string) $program->id)
                                >
                                    {{ $program->name }} ({{ $program->degree }})
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Tahun Lulus</span>
                        <input
                            type="number"
                            name="graduation_year"
                            min="1980"
                            max="2100"
                            value="{{ old('graduation_year', $editing?->graduation_year ?? date('Y')) }}"
                            required
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Jabatan / Pekerjaan</span>
                        <input
                            type="text"
                            name="occupation"
                            value="{{ old('occupation', $editing?->occupation) }}"
                            placeholder="Contoh: Software Engineer"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Instansi / Perusahaan</span>
                        <input
                            type="text"
                            name="company"
                            value="{{ old('company', $editing?->company) }}"
                            placeholder="Contoh: PT Karya Teknologi"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Foto Profil (jpg, png, webp · maks. 2 MB)</span>
                    <input
                        type="file"
                        name="photo"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3 py-2 text-body-sm text-light-on-surface"
                    >
                </label>

                <label class="flex items-start gap-gutter-sm p-gutter-sm rounded-DEFAULT bg-light-surface-container-low border border-light-outline-variant cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_public"
                        value="1"
                        @checked(old('is_public', $editing ? $editing->is_public : true))
                        class="mt-0.5 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary"
                    >
                    <span class="flex flex-col">
                        <span class="text-label-md text-light-on-surface">Tampilkan di direktori publik</span>
                        <span class="text-body-sm text-light-on-surface-variant">Hanya alumni dengan opsi ini aktif yang tampil di halaman publik.</span>
                    </span>
                </label>

                <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                    @if ($editing)
                        <a href="{{ route('admin.alumni.index') }}" class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                            Batal
                        </a>
                    @endif
                    <button type="submit" class="px-5 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Alumni' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
