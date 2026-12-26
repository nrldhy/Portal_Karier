@extends('layouts.app')

@section('title', 'Beranda — Pusat Karier & Alumni Universitas Nusantara')

@section('content')
    <!-- Hero dengan Pencarian Lowongan -->
    <section class="relative bg-light-primary text-light-on-primary overflow-hidden">
        <img
            src="{{ asset('images/hero-campus.jpg') }}"
            alt="Kampus Universitas Nusantara"
            class="absolute inset-0 w-full h-full object-cover opacity-25"
        >
        <div class="relative max-w-7xl mx-auto px-page-margin md:px-gutter-lg py-gutter-xl md:py-20">
            <div class="max-w-3xl flex flex-col gap-gutter-md md:gap-gutter-lg">
                <span class="inline-flex items-center gap-gutter-xs self-start px-3 py-1 rounded-full bg-accent text-on-accent text-label-md">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    <span>Portal Resmi Karier &amp; Jejaring Alumni</span>
                </span>

                <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                    Jembatan Menuju Karier Profesional dan Jejaring Alumni Unggul
                </h1>

                <p class="text-body-md md:text-body-lg text-light-primary-container max-w-prose text-pretty">
                    Temukan peluang kerja, program magang terkurasi, serta terhubung dengan ribuan alumni Universitas Nusantara yang berkarya di berbagai sektor industri.
                </p>

                <!-- Hero Search Form -->
                <form
                    action="{{ route('jobs.index') }}"
                    method="get"
                    class="bg-light-surface text-light-on-surface rounded-md p-gutter-md shadow-sm border border-light-outline-variant grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-center"
                >
                    <div class="md:col-span-6 relative flex items-center">
                        <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                        <input
                            type="search"
                            name="q"
                            aria-label="Cari posisi atau perusahaan"
                            placeholder="Cari posisi, keahlian, atau perusahaan..."
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-10 pr-3 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </div>
                    <div class="md:col-span-3">
                        <select
                            name="jenis"
                            aria-label="Pilih jenis kerja"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                            <option value="">Semua Jenis Kerja</option>
                            <option value="Penuh Waktu">Penuh Waktu</option>
                            <option value="Magang">Magang</option>
                            <option value="Paruh Waktu">Paruh Waktu</option>
                            <option value="Kontrak">Kontrak</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-gutter-xs px-4 md:px-5 py-2.5 rounded-DEFAULT bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-state-change"
                        >
                            <span class="text-label-lg">Cari Lowongan</span>
                        </button>
                    </div>
                </form>

                <!-- Ringkasan Statistik -->
                <div class="grid grid-cols-3 gap-gutter-sm md:gap-gutter-md bg-light-primary/90 md:bg-transparent rounded-md p-gutter-sm md:p-0 md:pt-gutter-sm max-w-xl">
                    <div>
                        <p class="font-headline text-headline-sm md:text-headline-md text-accent tabular-nums">{{ $stats['active_jobs'] }}</p>
                        <p class="text-body-sm text-light-primary-container">Lowongan Aktif</p>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm md:text-headline-md text-accent tabular-nums">{{ $stats['alumni_count'] }}</p>
                        <p class="text-body-sm text-light-primary-container">Alumni Terdata</p>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm md:text-headline-md text-accent tabular-nums">{{ $stats['partner_count'] }}</p>
                        <p class="text-body-sm text-light-primary-container">Mitra Industri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Pimpinan -->
    <section class="py-gutter-xl md:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg">
            <div class="bg-light-surface-container-low rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-md md:gap-gutter-lg items-center">
                <div class="md:col-span-4 lg:col-span-3 flex justify-center">
                    <img
                        src="{{ asset($settings['greeting_photo'] ?? 'images/rector-portrait.jpg') }}"
                        alt="{{ $settings['greeting_author'] ?? 'Kepala Pusat Karier & Alumni' }}"
                        class="w-36 h-36 md:w-56 md:h-56 object-cover rounded-md border border-light-outline-variant"
                    >
                </div>
                <div class="md:col-span-8 lg:col-span-9 flex flex-col gap-gutter-sm md:gap-gutter-md">
                    <span class="text-label-md text-light-secondary uppercase tracking-wider">
                        {{ $settings['greeting_subtitle'] ?? 'Sambutan Kepala Pusat Karier & Alumni' }}
                    </span>
                    <h2 class="font-headline text-headline-sm md:text-headline-md text-light-primary">
                        {{ $settings['greeting_title'] ?? 'Mempersiapkan Lulusan Adaptif di Era Transformasi Industri' }}
                    </h2>
                    <p class="text-body-md md:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                        "{{ $settings['greeting_body'] ?? '' }}"
                    </p>
                    <div>
                        <p class="text-title-md text-light-on-surface">{{ $settings['greeting_author'] ?? '' }}</p>
                        <p class="text-body-sm text-light-on-surface-variant">{{ $settings['greeting_role'] ?? '' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman -->
    <section class="py-gutter-xl md:py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <!-- Berita Terbaru (7 col) -->
            <div class="lg:col-span-7 flex flex-col gap-gutter-md md:gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-sm md:gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-primary">Berita Terkini</h2>
                    <span class="text-label-md text-light-secondary shrink-0">Kabar Kampus &amp; Karier</span>
                </div>

                @if ($featuredNews)
                    <article class="bg-light-surface rounded-md border border-light-outline-variant overflow-hidden flex flex-col">
                        @if ($featuredNews->image)
                            <img
                                src="{{ asset($featuredNews->image) }}"
                                alt="{{ $featuredNews->title }}"
                                class="w-full h-44 md:h-56 object-cover"
                            >
                        @endif
                        <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between md:justify-start gap-gutter-sm">
                                @if ($featuredNews->category)
                                    <x-badge variant="accent">{{ $featuredNews->category }}</x-badge>
                                @endif
                                @if ($featuredNews->published_at)
                                    <span class="text-body-sm text-light-on-surface-variant">
                                        {{ $featuredNews->published_at->locale('id')->translatedFormat('d F Y') }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $featuredNews->title }}</h3>
                            <p class="text-body-md text-light-on-surface-variant text-pretty">{{ $featuredNews->body }}</p>
                        </div>
                    </article>
                @endif

                @if ($secondaryNews->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        @foreach ($secondaryNews as $item)
                            <article class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
                                @if ($item->published_at)
                                    <span class="text-body-sm text-light-on-surface-variant">
                                        {{ $item->published_at->locale('id')->translatedFormat('d F Y') }}
                                    </span>
                                @endif
                                <h3 class="font-title text-title-md text-light-primary">{{ $item->title }}</h3>
                                <p class="text-body-md text-light-on-surface-variant">{{ $item->body }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Pengumuman (5 col) -->
            <div class="lg:col-span-5 flex flex-col gap-gutter-md md:gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-sm md:gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-primary">Pengumuman</h2>
                    <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full bg-light-primary text-light-on-primary text-label-sm tabular-nums shrink-0">
                        {{ $announcements->count() }} Baru
                    </span>
                </div>

                <div class="bg-light-surface rounded-md border border-light-outline-variant divide-y divide-light-outline-variant">
                    @forelse ($announcements as $announcement)
                        <article class="p-gutter-md flex flex-col gap-gutter-xs">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                @if ($announcement->badge_label)
                                    <x-badge :variant="$announcement->badge_variant ?? 'primary'">
                                        {{ $announcement->badge_label }}
                                    </x-badge>
                                @endif
                                @if ($announcement->published_at)
                                    <span class="text-body-sm text-light-on-surface-variant">
                                        {{ $announcement->published_at->locale('id')->translatedFormat('d M Y') }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $announcement->title }}</h3>
                            <p class="text-body-md text-light-on-surface-variant">{{ $announcement->body }}</p>
                        </article>
                    @empty
                        <div class="p-gutter-md text-body-md text-light-on-surface-variant">
                            Belum ada pengumuman terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-gutter-xl md:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg">
            <div class="mb-gutter-md md:mb-gutter-lg max-w-2xl">
                <h2 class="font-headline text-headline-md text-light-primary mb-gutter-xs">Visi &amp; Misi</h2>
                <p class="text-body-md text-light-on-surface-variant">Arah pengembangan layanan karier dan pemberdayaan alumni Universitas Nusantara.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md md:gap-gutter-lg">
                <div class="bg-light-primary text-light-on-primary rounded-md p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm md:gap-gutter-md">
                    <div class="inline-flex items-center gap-gutter-sm text-accent">
                        <span class="material-symbols-outlined text-[22px] md:text-[24px]" aria-hidden="true">visibility</span>
                        <h3 class="font-headline text-headline-sm">Visi</h3>
                    </div>
                    <p class="text-body-md md:text-body-lg text-light-on-primary/95 text-pretty">
                        {{ $settings['vision_text'] ?? '' }}
                    </p>
                </div>

                <div class="bg-light-surface-container-low rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm md:gap-gutter-md">
                    <div class="inline-flex items-center gap-gutter-sm text-light-primary">
                        <span class="material-symbols-outlined text-[22px] md:text-[24px]" aria-hidden="true">flag</span>
                        <h3 class="font-headline text-headline-sm">Misi</h3>
                    </div>
                    <ul class="flex flex-col gap-gutter-xs md:gap-gutter-sm text-body-md text-light-on-surface-variant list-disc pl-5">
                        @foreach ($missions as $mission)
                            <li>{{ $mission }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi -->
    <section class="py-gutter-xl md:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-xs md:gap-gutter-md mb-gutter-md md:mb-gutter-lg">
                <div>
                    <h2 class="font-headline text-headline-md text-light-primary mb-gutter-xs">Program Studi Unggulan</h2>
                    <p class="text-body-md text-light-on-surface-variant">Profil keterserapan lulusan berdasarkan data tracer study terbaru.</p>
                </div>
                <a href="{{ route('alumni.index') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-light-primary hover:underline self-start md:self-auto pt-1 md:pt-0">
                    <span>Lihat Direktori Alumni</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md items-stretch">
                @foreach ($studyPrograms as $program)
                    <x-study-program-card :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Fasilitas Pusat Karier -->
    <section class="py-gutter-xl md:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg">
            <div class="mb-gutter-md md:mb-gutter-lg">
                <h2 class="font-headline text-headline-md text-light-primary mb-gutter-xs">Fasilitas Layanan Karier</h2>
                <p class="text-body-md text-light-on-surface-variant">Sarana fisik dan digital yang dapat dimanfaatkan mahasiswa serta alumni secara gratis.</p>
            </div>

            @php
                $facilityImage = $facilities->firstWhere('image', '!=', null)?->image ?? 'images/facility-counseling.jpg';
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md md:gap-gutter-lg items-center">
                <div class="lg:col-span-6">
                    <img
                        src="{{ asset($facilityImage) }}"
                        alt="Ruang Konseling dan Kolaborasi Pusat Karier"
                        class="w-full h-48 md:h-72 object-cover rounded-md border border-light-outline-variant"
                    >
                </div>
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <x-facility-card :facility="$facility" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
