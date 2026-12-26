@props([
    'program',
])

<a
    href="{{ route('alumni.index', ['prodi' => $program->id]) }}"
    class="h-full flex flex-col justify-between bg-light-surface rounded-md border border-light-outline-variant p-gutter-md md:p-gutter-lg gap-gutter-xs md:gap-gutter-sm hover:border-light-primary transition-colors duration-state-change"
>
    <header class="flex flex-col gap-gutter-xs">
        <h3 class="font-title text-title-md text-light-primary">
            {{ $program->name }} ({{ $program->degree }})
        </h3>
        @if ($program->faculty || $program->accreditation)
            <p class="text-body-sm text-light-on-surface-variant">
                {{ collect([$program->faculty, $program->accreditation])->filter()->implode(' · ') }}
            </p>
        @endif
    </header>
    <p class="text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
</a>
