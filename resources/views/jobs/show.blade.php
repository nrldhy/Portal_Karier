@extends('layouts.app')

@section('title', $job->title.' — Pusat Karier & Alumni Universitas Nusantara')

@section('content')
    @php
        $isOpen = $job->isOpen();
        $refCode = 'REF-'.str_pad((string) $job->id, 4, '0', STR_PAD_LEFT);
    @endphp

    <div
        x-data="{ applyOpen: false, submitted: false }"
        @keydown.escape.window="applyOpen = false"
        class="bg-light-surface-container-low py-gutter-lg md:py-gutter-xl"
    >
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg flex flex-col gap-gutter-md md:gap-gutter-lg">
            <!-- Contextual Back Link -->
            <div>
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-light-primary hover:underline">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Lowongan</span>
                </a>
            </div>

            <!-- Job Header Card -->
            <section class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-xl flex flex-col md:flex-row md:items-center justify-between gap-gutter-md md:gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-xs md:gap-gutter-sm">
                        <x-badge :variant="$job->typeBadgeVariant()" class="py-1">{{ $job->type }}</x-badge>
                        <x-badge :variant="$isOpen ? 'success' : 'neutral'" class="py-1">{{ $job->statusLabel() }}</x-badge>
                        @if ($job->deadline)
                            <x-badge variant="warning" class="py-1">
                                Batas Lamaran: {{ $job->deadline->locale('id')->translatedFormat('d F Y') }}
                            </x-badge>
                        @endif
                        <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $refCode }}</span>
                    </div>

                    <h1 class="font-headline text-headline-md md:text-headline-lg text-light-primary">
                        {{ $job->title }}
                    </h1>

                    <div class="flex flex-col md:flex-row md:flex-wrap md:items-center gap-y-gutter-xs gap-x-gutter-lg text-body-md text-light-on-surface-variant">
                        <span class="inline-flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">business</span>
                            <span>{{ $job->company }}</span>
                        </span>
                        <span class="inline-flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">location_on</span>
                            <span>{{ $job->location }}</span>
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm shrink-0">
                    @if (! $isOpen)
                        <button
                            type="button"
                            disabled
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-DEFAULT bg-light-primary text-light-on-primary font-label opacity-50 cursor-not-allowed"
                        >
                            <span class="text-label-lg">Ditutup</span>
                        </button>
                    @elseif ($job->apply_url)
                        <a
                            href="{{ $job->apply_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-DEFAULT bg-light-primary text-light-on-primary font-label hover:opacity-90 transition-colors duration-state-change"
                        >
                            <span class="text-label-lg">Lamar</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                        </a>
                    @else
                        <button
                            type="button"
                            @click="submitted = false; applyOpen = true"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-DEFAULT bg-light-primary text-light-on-primary font-label hover:opacity-90 transition-colors duration-state-change"
                        >
                            <span class="text-label-lg">Lamar</span>
                        </button>
                    @endif
                </div>
            </section>

            <!-- Detail Body + Summary Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md md:gap-gutter-lg items-start">
                <!-- Main Description (8 col) -->
                <div class="lg:col-span-8 bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-lg">
                    <section class="flex flex-col gap-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-light-primary">Deskripsi Pekerjaan</h2>
                        <div class="text-body-md text-light-on-surface-variant text-pretty max-w-prose space-y-3">
                            {!! nl2br(e($job->description)) !!}
                        </div>
                    </section>
                </div>

                <!-- Sidebar Summary (4 col) -->
                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-primary">Ringkasan Lowongan</h2>
                        <dl class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                            <div class="pt-gutter-xs flex justify-between items-center gap-gutter-sm">
                                <dt class="text-body-md text-light-on-surface-variant">Status</dt>
                                <dd>
                                    <x-badge :variant="$isOpen ? 'success' : 'neutral'">{{ $job->statusLabel() }}</x-badge>
                                </dd>
                            </div>
                            <div class="pt-gutter-sm flex justify-between gap-gutter-sm">
                                <dt class="text-body-md text-light-on-surface-variant">Batas Lamaran</dt>
                                <dd class="text-label-lg text-light-on-surface text-right">
                                    {{ $job->deadline ? $job->deadline->locale('id')->translatedFormat('d F Y') : 'Tidak ditentukan' }}
                                </dd>
                            </div>
                            <div class="pt-gutter-sm flex justify-between gap-gutter-sm">
                                <dt class="text-body-md text-light-on-surface-variant">Jenis Kerja</dt>
                                <dd class="text-label-lg text-light-on-surface text-right">{{ $job->type }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex justify-between gap-gutter-sm">
                                <dt class="text-body-md text-light-on-surface-variant">Lokasi</dt>
                                <dd class="text-label-lg text-light-on-surface text-right">{{ $job->location }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex justify-between gap-gutter-sm">
                                <dt class="text-body-md text-light-on-surface-variant">Perusahaan</dt>
                                <dd class="text-label-lg text-light-on-surface text-right">{{ $job->company }}</dd>
                            </div>
                        </dl>

                        @if (! $isOpen)
                            <button
                                type="button"
                                disabled
                                class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded-DEFAULT bg-light-surface-container-high text-light-on-surface-variant font-label cursor-not-allowed"
                            >
                                <span class="text-label-lg">Pendaftaran Ditutup</span>
                            </button>
                        @elseif ($job->apply_url)
                            <a
                                href="{{ $job->apply_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded-DEFAULT bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-state-change"
                            >
                                <span class="text-label-lg">Lamar Sekarang</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                            </a>
                        @else
                            <button
                                type="button"
                                @click="submitted = false; applyOpen = true"
                                class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded-DEFAULT bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-state-change"
                            >
                                <span class="text-label-lg">Lamar Sekarang</span>
                            </button>
                        @endif
                    </div>
                </aside>
            </div>
        </div>

        <!-- Apply Modal (Fallback bila apply_url kosong) -->
        <div
            x-show="applyOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="apply-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-page-margin bg-light-on-surface/50"
        >
            <div @click.outside="applyOpen = false" class="bg-light-surface rounded-md border border-light-outline-variant w-full max-w-md p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h2 id="apply-modal-title" class="font-headline text-headline-sm text-light-primary">Kirim Lamaran</h2>
                    <button
                        type="button"
                        @click="applyOpen = false"
                        aria-label="Tutup dialog"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <p class="text-body-md text-light-on-surface-variant">
                    Lamar posisi <strong>{{ $job->title }}</strong> di {{ $job->company }}.
                </p>

                <form x-show="!submitted" @submit.prevent="submitted = true" class="flex flex-col gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Nama Lengkap</span>
                        <input type="text" required placeholder="Masukkan nama sesuai ijazah" class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface">
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Email Aktif</span>
                        <input type="email" required placeholder="nama@mahasiswa.univ-nusantara.ac.id" class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface">
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="text-label-md text-light-on-surface">Tautan Portofolio / CV (PDF)</span>
                        <input type="url" required placeholder="https://drive.google.com/..." class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md text-light-on-surface">
                    </label>
                    <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                        <button type="button" @click="applyOpen = false" class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant text-label-lg text-light-on-surface">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-lg hover:opacity-90">Kirim Lamaran</button>
                    </div>
                </form>

                <div x-show="submitted" class="p-gutter-md rounded-DEFAULT bg-success-container text-on-success-container text-body-md">
                    Lamaran Anda berhasil dikirim. Tim rekrutmen akan menghubungi melalui email terdaftar.
                </div>
            </div>
        </div>
    </div>
@endsection
