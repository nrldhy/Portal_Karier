@props([
    'job',
])

@php
    $isOpen = $job->isOpen();
@endphp

<article class="h-full flex flex-col justify-between bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg gap-gutter-md hover:border-light-primary transition-colors duration-state-change">
    <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-sm">
            <div class="flex flex-wrap items-center gap-gutter-xs">
                <x-badge :variant="$job->typeBadgeVariant()" class="py-1">{{ $job->type }}</x-badge>
                <x-badge :variant="$isOpen ? 'success' : 'neutral'" class="py-1">{{ $job->statusLabel() }}</x-badge>
            </div>
            <span class="text-body-sm text-light-on-surface-variant shrink-0">{{ $job->location }}</span>
        </div>

        <header class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-md text-light-primary">{{ $job->title }}</h2>
            <p class="text-body-sm text-light-on-surface-variant">{{ $job->company }}</p>
        </header>

        <p class="text-body-md text-light-on-surface-variant line-clamp-3">
            {{ $job->description }}
        </p>
    </div>

    <footer class="flex items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <div class="flex flex-col min-w-0">
            <span class="text-body-sm text-light-on-surface-variant">
                @if ($job->deadline)
                    Batas: {{ $job->deadline->locale('id')->translatedFormat('d M Y') }}
                @else
                    Tanpa batas waktu
                @endif
            </span>
        </div>
        <a
            href="{{ route('jobs.show', $job) }}"
            class="inline-flex items-center justify-center gap-gutter-xs px-4 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary text-label-md hover:opacity-90 shrink-0"
        >
            <span>Detail</span>
        </a>
    </footer>
</article>
