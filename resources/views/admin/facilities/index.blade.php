@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('page_title', 'Kelola Fasilitas')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <section class="xl:col-span-7 flex flex-col gap-gutter-sm min-w-0">
            <h2 class="font-headline text-headline-sm text-light-primary">Daftar Fasilitas Layanan</h2>

            <div class="w-full bg-light-surface rounded-md border border-light-outline-variant overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Nama Fasilitas</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant">Ikon</th>
                                <th scope="col" class="px-4 py-3 text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($facilities as $facility)
                                <tr class="hover:bg-light-surface-container-low">
                                    <td class="px-4 py-3 text-body-md font-semibold text-light-on-surface">{{ $facility->name }}</td>
                                    <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $facility->icon ?: 'apartment' }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('admin.facilities.index', ['edit' => $facility->id]) }}" class="text-label-md text-light-primary hover:underline">Ubah</a>
                                        <x-admin.delete-button :action="route('admin.facilities.destroy', $facility)" :label="$facility->name" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-body-md text-light-on-surface-variant text-center">Belum ada fasilitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($facilities->hasPages())
                <div class="pt-gutter-xs">{{ $facilities->links() }}</div>
            @endif
        </section>

        <section class="xl:col-span-5 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">{{ $editing ? 'Ubah Fasilitas' : 'Tambah Fasilitas' }}</h2>
                <x-badge :variant="$editing ? 'primary' : 'accent'">{{ $editing ? 'Mode Ubah' : 'Mode Tambah' }}</x-badge>
            </div>

            <form
                action="{{ $editing ? route('admin.facilities.update', $editing) : route('admin.facilities.store') }}"
                method="post"
                enctype="multipart/form-data"
                class="flex flex-col gap-gutter-md"
            >
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Nama Fasilitas</span>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $editing?->name) }}"
                        required
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Nama Ikon Material Symbols (Opsional)</span>
                    <input
                        type="text"
                        name="icon"
                        value="{{ old('icon', $editing?->icon ?? 'apartment') }}"
                        placeholder="forum / meeting_room / co_present / hub"
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Gambar Fasilitas (jpg, png, webp · maks. 2 MB)</span>
                    <input
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3 py-2 text-body-sm text-light-on-surface"
                    >
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Deskripsi Fasilitas</span>
                    <textarea
                        name="description"
                        rows="3"
                        required
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >{{ old('description', $editing?->description) }}</textarea>
                </label>

                <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                    @if ($editing)
                        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant text-label-lg text-light-on-surface">Batal</a>
                    @endif
                    <button type="submit" class="px-5 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
