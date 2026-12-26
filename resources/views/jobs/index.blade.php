@extends('layouts.app')

@section('title', 'Daftar Lowongan — Pusat Karier & Alumni Universitas Nusantara')

@section('content')
    <div class="bg-light-surface-container-low min-h-full">
        <!-- Page Header & Filter Bar -->
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg md:py-gutter-xl">
            <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg flex flex-col gap-gutter-md md:gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-headline text-headline-md md:text-headline-lg text-light-primary">
                        Daftar Lowongan Kerja &amp; Magang
                    </h1>
                    <p class="text-body-md text-light-on-surface-variant">
                        Peluang karier terverifikasi dari mitra industri resmi Universitas Nusantara.
                    </p>
                </div>

                <!-- Search & Filter Jenis Kerja -->
                <form action="{{ route('jobs.index') }}" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm md:gap-gutter-md items-end">
                    <label class="md:col-span-6 flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Pencarian Lowongan</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                            <input
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Cari posisi, perusahaan, atau lokasi..."
                                class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                            >
                        </div>
                    </label>

                    <label class="md:col-span-3 flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Filter Jenis Kerja</span>
                        <select
                            name="jenis"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                            <option value="">Semua Jenis Kerja</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" @selected($selectedType === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="md:col-span-3 flex items-center gap-gutter-sm">
                        <button
                            type="submit"
                            class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90 transition-colors duration-state-change"
                        >
                            Cari
                        </button>
                        <a
                            href="{{ route('jobs.index') }}"
                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-primary text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change"
                        >
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Quick Filter Chips -->
                <div class="flex flex-wrap items-center gap-gutter-xs md:gap-gutter-sm" role="group" aria-label="Filter cepat jenis kerja">
                    <a
                        href="{{ route('jobs.index', array_filter(['q' => $search])) }}"
                        class="px-3 md:px-3.5 py-1.5 rounded-full text-label-md transition-colors duration-state-change {{ $selectedType === '' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                    >
                        Semua ({{ $totalAll }})
                    </a>
                    @foreach ($types as $type)
                        <a
                            href="{{ route('jobs.index', array_filter(['q' => $search, 'jenis' => $type])) }}"
                            class="px-3 md:px-3.5 py-1.5 rounded-full text-label-md transition-colors duration-state-change {{ $selectedType === $type ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                        >
                            {{ $type }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Job Cards Grid -->
        <section class="py-gutter-lg md:py-gutter-xl">
            <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg flex flex-col gap-gutter-md">
                <p class="text-body-md text-light-on-surface-variant">
                    @if ($jobs->total() > 0)
                        Menampilkan {{ $jobs->firstItem() }}–{{ $jobs->lastItem() }} dari {{ $jobs->total() }} lowongan tersedia
                    @else
                        Menampilkan 0 lowongan tersedia
                    @endif
                </p>

                @if ($jobs->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md md:gap-gutter-lg items-stretch">
                        @foreach ($jobs as $job)
                            <x-job-card :job="$job" />
                        @endforeach
                    </div>

                    @if ($jobs->hasPages())
                        <div class="pt-gutter-md">
                            {{ $jobs->links() }}
                        </div>
                    @endif
                @else
                    <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg md:p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-[36px] text-light-on-surface-variant" aria-hidden="true">work_off</span>
                        <p class="font-title text-title-md text-light-on-surface">Lowongan tidak ditemukan</p>
                        <p class="text-body-md text-light-on-surface-variant">Coba ubah kata kunci pencarian atau pilih jenis kerja lainnya.</p>
                        <a href="{{ route('jobs.index') }}" class="mt-2 inline-flex items-center px-4 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-md hover:opacity-90">
                            Tampilkan Semua Lowongan
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
