@extends('layouts.app')

@section('title', 'Direktori Alumni — Pusat Karier & Alumni Universitas Nusantara')

@section('content')
    <div class="bg-light-surface-container-low min-h-full">
        <!-- Filter Header -->
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg md:py-gutter-xl">
            <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg flex flex-col gap-gutter-md md:gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-headline text-headline-md md:text-headline-lg text-light-primary">
                        Direktori Alumni
                    </h1>
                    <p class="text-body-md text-light-on-surface-variant">
                        Telusuri jejaring lulusan Universitas Nusantara berdasarkan nama, program studi, dan tahun kelulusan.
                    </p>
                </div>

                <form action="{{ route('alumni.index') }}" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm md:gap-gutter-md items-end">
                    <label class="md:col-span-5 flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Cari Alumni</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                            <input
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Nama alumni, jabatan, atau instansi..."
                                class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                            >
                        </div>
                    </label>

                    <label class="md:col-span-3 flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Program Studi</span>
                        <select
                            name="prodi"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                            <option value="">Semua Program Studi</option>
                            @foreach ($studyPrograms as $program)
                                <option
                                    value="{{ $program->id }}"
                                    @selected($selectedProdi === (string) $program->id || $selectedProdi === $program->name)
                                >
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Tahun Lulus</span>
                        <select
                            name="tahun"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" @selected($selectedYear === (string) $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="md:col-span-2 flex items-center gap-gutter-sm">
                        <button
                            type="submit"
                            class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90 transition-colors duration-state-change"
                        >
                            Cari
                        </button>
                        <a
                            href="{{ route('alumni.index') }}"
                            class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-primary text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change"
                        >
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </section>

        <!-- Alumni Cards Grid -->
        <section class="py-gutter-lg md:py-gutter-xl">
            <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg flex flex-col gap-gutter-md">
                <p class="text-body-md text-light-on-surface-variant">
                    @if ($alumni->total() > 0)
                        Menampilkan {{ $alumni->firstItem() }}–{{ $alumni->lastItem() }} dari {{ $alumni->total() }} profil alumni
                    @else
                        Menampilkan 0 profil alumni
                    @endif
                </p>

                @if ($alumni->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md md:gap-gutter-lg items-stretch">
                        @foreach ($alumni as $alumnus)
                            <x-alumni-card :alumnus="$alumnus" />
                        @endforeach
                    </div>

                    @if ($alumni->hasPages())
                        <div class="pt-gutter-md">
                            {{ $alumni->links() }}
                        </div>
                    @endif
                @else
                    <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg md:p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-[36px] text-light-on-surface-variant" aria-hidden="true">person_search</span>
                        <p class="font-title text-title-md text-light-on-surface">Profil alumni tidak ditemukan</p>
                        <p class="text-body-md text-light-on-surface-variant">Silakan ubah kata kunci, program studi, atau tahun lulus.</p>
                        <a href="{{ route('alumni.index') }}" class="mt-2 inline-flex items-center px-4 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-md hover:opacity-90">
                            Tampilkan Semua Alumni
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
