@props([
    'facility',
])

<article class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
    <span class="material-symbols-outlined text-[24px] text-light-primary" aria-hidden="true">
        {{ $facility->icon ?: 'apartment' }}
    </span>
    <h3 class="font-title text-title-md text-light-on-surface">{{ $facility->name }}</h3>
    <p class="text-body-md text-light-on-surface-variant text-pretty">{{ $facility->description }}</p>
</article>
