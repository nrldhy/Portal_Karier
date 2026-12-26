@extends('layouts.admin')

@section('title', 'Sambutan & Visi-Misi')
@section('page_title', 'Ubah Sambutan & Visi-Misi')

@section('content')
    <form
        action="{{ route('admin.settings.update') }}"
        method="post"
        enctype="multipart/form-data"
        class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start"
    >
        @csrf
        @method('PUT')

        <!-- Sambutan Pimpinan -->
        <section class="xl:col-span-7 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-light-primary border-b border-light-outline-variant pb-gutter-sm">
                Teks Sambutan Pimpinan
            </h2>

            <label class="flex flex-col gap-gutter-xs">
                <span class="text-label-md text-light-on-surface">Subjudul Sambutan</span>
                <input
                    type="text"
                    name="greeting_subtitle"
                    value="{{ old('greeting_subtitle', $settings['greeting_subtitle'] ?? '') }}"
                    required
                    class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                >
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="text-label-md text-light-on-surface">Judul Sambutan</span>
                <input
                    type="text"
                    name="greeting_title"
                    value="{{ old('greeting_title', $settings['greeting_title'] ?? '') }}"
                    required
                    class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                >
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="text-label-md text-light-on-surface">Isi Sambutan</span>
                <textarea
                    name="greeting_body"
                    rows="4"
                    required
                    class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                >{{ old('greeting_body', $settings['greeting_body'] ?? '') }}</textarea>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Nama Pimpinan</span>
                    <input
                        type="text"
                        name="greeting_author"
                        value="{{ old('greeting_author', $settings['greeting_author'] ?? '') }}"
                        required
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-light-on-surface">Jabatan</span>
                    <input
                        type="text"
                        name="greeting_role"
                        value="{{ old('greeting_role', $settings['greeting_role'] ?? '') }}"
                        required
                        class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                    >
                </label>
            </div>

            <label class="flex flex-col gap-gutter-xs">
                <span class="text-label-md text-light-on-surface">Foto Pimpinan (jpg, png, webp · maks. 2 MB)</span>
                <input
                    type="file"
                    name="greeting_photo"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3 py-2 text-body-sm text-light-on-surface"
                >
            </label>
        </section>

        <!-- Visi & Misi -->
        <section class="xl:col-span-5 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-light-primary border-b border-light-outline-variant pb-gutter-sm">
                Visi &amp; Misi
            </h2>

            <label class="flex flex-col gap-gutter-xs">
                <span class="text-label-md text-light-on-surface">Visi</span>
                <textarea
                    name="vision_text"
                    rows="4"
                    required
                    class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                >{{ old('vision_text', $settings['vision_text'] ?? '') }}</textarea>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="text-label-md text-light-on-surface">Daftar Misi (satu poin per baris)</span>
                <textarea
                    name="mission_text"
                    rows="6"
                    required
                    class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface"
                >{{ old('mission_text', $missionText) }}</textarea>
            </label>

            <div class="flex justify-end pt-gutter-xs">
                <button type="submit" class="px-5 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90">
                    Simpan Perubahan
                </button>
            </div>
        </section>
    </form>
@endsection
