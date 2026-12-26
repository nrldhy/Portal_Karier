@extends('layouts.admin')

@section('title', 'Ringkasan Dashboard')
@section('page_title', 'Dashboard Pengelola')

@section('header_action')
    <a
        href="{{ route('admin.jobs.index') }}"
        class="shrink-0 inline-flex items-center justify-center gap-gutter-xs px-3.5 sm:px-4 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary font-label hover:opacity-90 transition-colors duration-state-change"
    >
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span class="text-label-md">Kelola Lowongan</span>
    </a>
@endsection

@section('content')
    <!-- Metrics Row -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md">
        <article class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-body-sm text-light-on-surface-variant">Lowongan Aktif</span>
            <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $metrics['active_jobs'] }}</p>
            <span class="text-body-sm text-light-on-surface-variant">Dari {{ $metrics['total_jobs'] }} total lowongan</span>
        </article>
        <article class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-body-sm text-light-on-surface-variant">Alumni Terdaftar</span>
            <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $metrics['total_alumni'] }}</p>
            <span class="text-body-sm text-light-on-surface-variant">{{ $metrics['public_alumni'] }} tampil di direktori publik</span>
        </article>
        <article class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-body-sm text-light-on-surface-variant">Berita &amp; Pengumuman</span>
            <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $metrics['total_news'] + $metrics['total_announcements'] }}</p>
            <span class="text-body-sm text-light-on-surface-variant">{{ $metrics['total_news'] }} berita · {{ $metrics['total_announcements'] }} pengumuman</span>
        </article>
        <article class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-body-sm text-light-on-surface-variant">Program Studi &amp; Fasilitas</span>
            <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $metrics['total_programs'] + $metrics['total_facilities'] }}</p>
            <span class="text-body-sm text-light-on-surface-variant">{{ $metrics['total_programs'] }} prodi · {{ $metrics['total_facilities'] }} fasilitas</span>
        </article>
    </section>

    <!-- Recent Tables -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-gutter-lg items-start">
        <section class="bg-light-surface rounded-md border border-light-outline-variant overflow-hidden">
            <div class="px-4 py-3 border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-title-md text-light-primary">Lowongan Terbaru</h2>
                <a href="{{ route('admin.jobs.index') }}" class="text-label-md text-light-primary hover:underline">Kelola</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-label-md text-light-on-surface-variant">Posisi</th>
                            <th scope="col" class="px-4 py-2.5 text-label-md text-light-on-surface-variant">Perusahaan</th>
                            <th scope="col" class="px-4 py-2.5 text-label-md text-light-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($recentJobs as $job)
                            <tr>
                                <td class="px-4 py-3 text-body-md font-semibold text-light-on-surface">{{ $job->title }}</td>
                                <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $job->company }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :variant="$job->isOpen() ? 'success' : 'neutral'">{{ $job->statusLabel() }}</x-badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-body-md text-light-on-surface-variant text-center">Belum ada data lowongan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-light-surface rounded-md border border-light-outline-variant overflow-hidden">
            <div class="px-4 py-3 border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-title-md text-light-primary">Alumni Terbaru</h2>
                <a href="{{ route('admin.alumni.index') }}" class="text-label-md text-light-primary hover:underline">Kelola</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-label-md text-light-on-surface-variant">Nama</th>
                            <th scope="col" class="px-4 py-2.5 text-label-md text-light-on-surface-variant">Program Studi</th>
                            <th scope="col" class="px-4 py-2.5 text-label-md text-light-on-surface-variant">Publik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($recentAlumni as $alumnus)
                            <tr>
                                <td class="px-4 py-3 text-body-md font-semibold text-light-on-surface">{{ $alumnus->name }}</td>
                                <td class="px-4 py-3 text-body-md text-light-on-surface-variant">{{ $alumnus->studyProgram?->name }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :variant="$alumnus->is_public ? 'success' : 'neutral'">
                                        {{ $alumnus->is_public ? 'Publik' : 'Tersembunyi' }}
                                    </x-badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-body-md text-light-on-surface-variant text-center">Belum ada data alumni.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
