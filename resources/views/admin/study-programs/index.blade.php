@extends('layouts.admin')

@section('title', 'Kelola Program Studi')
@section('page_title', 'Kelola Program Studi')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <section class="xl:col-span-7 flex flex-col gap-gutter-sm min-w-0">
            <h2 class="font-headline text-headline-sm text-light-primary">Daftar Program Studi</h2>

            <div class="w-full bg-light-surface rounded-md border border-light-outline-variant overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Program Studi</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Jenjang</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Akreditasi</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Alumni</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($studyPrograms as $program)
                                <tr class="hover:bg-light-surface-container-low">
                                    <td class="px-4 py-3 text-body-md font-semibold text-light-on-surface">{{ $program->name }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $program->degree }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $program->accreditation ?: '—' }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant tabular-nums">{{ $program->alumni_count }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('admin.study-programs.index', ['edit' => $program->id]) }}" class="text-label-md text-light-primary hover:underline">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.study-programs.destroy', $program)" :label="$program->name" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-body-md text-light-on-surface-variant text-center">Belum ada program studi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($studyPrograms->hasPages())
                <div class="pt-gutter-xs">{{ $studyPrograms->links() }}</div>
            @endif
        </section>

        <section class="xl:col-span-5 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">{{ $editing ? 'Ubah Program Studi' : 'Tambah Program Studi' }}</h2>
                <x-badge :variant="$editing ? 'primary' : 'accent'">{{ $editing ? 'Mode Ubah' : 'Mode Tambah' }}</x-badge>
            </div>

            <form
                action="{{ $editing ? route('admin.study-programs.update', $editing) : route('admin.study-programs.store') }}"
                method="post"
                class="flex flex-col gap-gutter-md"
            >
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                    <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Nama Program Studi</span>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $editing?->name) }}"
                            required
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                        >
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Jenjang</span>
                        <input
                            type="text"
                            name="degree"
                            value="{{ old('degree', $editing?->degree ?? 'S1') }}"
                            required
                            placeholder="S1 / D3"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                        >
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Fakultas</span>
                        <input
                            type="text"
                            name="faculty"
                            value="{{ old('faculty', $editing?->faculty) }}"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                        >
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Akreditasi</span>
                        <input
                            type="text"
                            name="accreditation"
                            value="{{ old('accreditation', $editing?->accreditation) }}"
                            placeholder="Akreditasi Unggul"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                        >
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Deskripsi Singkat</span>
                    <textarea
                        name="description"
                        rows="3"
                        required
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >{{ old('description', $editing?->description) }}</textarea>
                </label>

                <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                    @if ($editing)
                        <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant text-label-lg text-light-on-surface">Batal</a>
                    @endif
                    <button type="submit" class="px-5 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
