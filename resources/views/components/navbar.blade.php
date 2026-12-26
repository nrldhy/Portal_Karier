<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
    class="sticky top-0 z-30 bg-light-primary text-light-on-primary border-b border-light-primary-container/20"
>
    <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg h-16 flex items-center justify-between gap-gutter-sm md:gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0 shrink-0">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT bg-accent text-on-accent shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
            </span>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-label-lg text-light-on-primary leading-tight truncate">Pusat Karier &amp; Alumni</span>
                <span class="text-body-sm text-light-primary-container leading-tight truncate">Universitas Nusantara</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-lg">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('home') ? 'text-accent border-b-2 border-accent' : 'text-light-on-primary/90 hover:text-accent' }}">
                Beranda
            </a>
            <a href="{{ route('jobs.index') }}" @if(request()->routeIs('jobs.*')) aria-current="page" @endif class="text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('jobs.*') ? 'text-accent border-b-2 border-accent' : 'text-light-on-primary/90 hover:text-accent' }}">
                Lowongan
            </a>
            <a href="{{ route('alumni.index') }}" @if(request()->routeIs('alumni.*')) aria-current="page" @endif class="text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('alumni.*') ? 'text-accent border-b-2 border-accent' : 'text-light-on-primary/90 hover:text-accent' }}">
                Direktori Alumni
            </a>
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="hidden md:inline-flex items-center gap-gutter-xs px-4 py-2 rounded-DEFAULT bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                <span class="text-label-lg">{{ auth()->check() ? 'Dashboard Admin' : 'Masuk Admin' }}</span>
            </a>
            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-label="Buka menu navigasi"
                aria-controls="mobile-menu"
                class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT border border-light-on-primary/30 text-light-on-primary hover:bg-light-on-primary/10 shrink-0"
            >
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <!-- Menu Mobile (Alpine.js) -->
    <div
        id="mobile-menu"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="md:hidden bg-light-primary border-t border-light-on-primary/15 px-page-margin py-gutter-md"
    >
        <nav aria-label="Navigasi seluler" class="flex flex-col gap-gutter-sm">
            <a href="{{ route('home') }}" @click="open = false" @if(request()->routeIs('home')) aria-current="page" @endif class="px-3 py-2 rounded-DEFAULT text-label-lg {{ request()->routeIs('home') ? 'bg-light-on-primary/10 text-accent' : 'text-light-on-primary hover:bg-light-on-primary/10' }}">
                Beranda
            </a>
            <a href="{{ route('jobs.index') }}" @click="open = false" @if(request()->routeIs('jobs.*')) aria-current="page" @endif class="px-3 py-2 rounded-DEFAULT text-label-lg {{ request()->routeIs('jobs.*') ? 'bg-light-on-primary/10 text-accent' : 'text-light-on-primary hover:bg-light-on-primary/10' }}">
                Lowongan
            </a>
            <a href="{{ route('alumni.index') }}" @click="open = false" @if(request()->routeIs('alumni.*')) aria-current="page" @endif class="px-3 py-2 rounded-DEFAULT text-label-lg {{ request()->routeIs('alumni.*') ? 'bg-light-on-primary/10 text-accent' : 'text-light-on-primary hover:bg-light-on-primary/10' }}">
                Direktori Alumni
            </a>
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" @click="open = false" class="mt-2 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded-DEFAULT bg-accent text-on-accent text-label-lg">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                <span>{{ auth()->check() ? 'Dashboard Admin' : 'Masuk Admin' }}</span>
            </a>
        </nav>
    </div>
</header>
