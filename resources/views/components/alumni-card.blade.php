@props([
    'alumnus',
])

<article class="h-full flex flex-col justify-between bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg gap-gutter-md">
    <div class="flex items-start gap-gutter-md">
        @if ($alumnus->photo)
            <img
                src="{{ asset($alumnus->photo) }}"
                alt="{{ $alumnus->name }}"
                class="w-16 h-16 rounded-full object-cover border border-light-outline-variant shrink-0"
            >
        @else
            <div class="w-16 h-16 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-headline-sm shrink-0">
                {{ $alumnus->initials() }}
            </div>
        @endif

        <div class="flex flex-col gap-gutter-xs min-w-0">
            <h2 class="font-title text-title-md text-light-primary">{{ $alumnus->name }}</h2>
            <p class="text-body-sm text-light-on-surface-variant">
                {{ $alumnus->studyProgram?->name ?? 'Program Studi' }} · Lulus {{ $alumnus->graduation_year }}
            </p>
            @if ($alumnus->studyProgram?->degree)
                <x-badge variant="primary" class="self-start">{{ $alumnus->studyProgram->degree }}</x-badge>
            @endif
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs pt-gutter-sm border-t border-light-outline-variant">
        <p class="text-label-lg text-light-on-surface">{{ $alumnus->occupation ?: 'Alumni Universitas Nusantara' }}</p>
        @if ($alumnus->company)
            <p class="text-body-md text-light-on-surface-variant">{{ $alumnus->company }}</p>
        @endif
    </div>
</article>
