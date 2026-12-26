<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Pusat Karier &amp; Alumni</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased overflow-x-hidden">
    <div
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        class="min-h-screen flex flex-col lg:flex-row overflow-x-hidden"
    >
        <!-- Backdrop Mobile Sidebar -->
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-light-on-surface/50 lg:hidden"
        ></div>

        <!-- Sidebar Desktop & Mobile Drawer -->
        <aside
            :class="sidebarOpen ? 'flex fixed inset-y-0 left-0 z-50 w-64' : 'hidden lg:flex lg:w-64 lg:shrink-0'"
            class="min-h-screen flex-col justify-between bg-light-primary text-light-on-primary border-r border-light-primary-container/20 p-gutter-md"
        >
            <div class="flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-sm px-2 py-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT bg-accent text-on-accent shrink-0">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                        </span>
                        <div class="flex flex-col">
                            <span class="font-headline text-label-lg text-light-on-primary leading-tight">Admin Portal</span>
                            <span class="text-body-sm text-light-primary-container leading-tight">Pusat Karier</span>
                        </div>
                    </a>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup sidebar"
                        class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT text-light-on-primary hover:bg-light-on-primary/10"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Ringkasan'],
                        ['route' => 'admin.jobs.index', 'pattern' => 'admin.jobs.*', 'icon' => 'work', 'label' => 'Lowongan'],
                        ['route' => 'admin.alumni.index', 'pattern' => 'admin.alumni.*', 'icon' => 'group', 'label' => 'Alumni'],
                        ['route' => 'admin.news.index', 'pattern' => 'admin.news.*', 'icon' => 'newspaper', 'label' => 'Berita'],
                        ['route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'icon' => 'campaign', 'label' => 'Pengumuman'],
                        ['route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'icon' => 'menu_book', 'label' => 'Program Studi'],
                        ['route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'icon' => 'apartment', 'label' => 'Fasilitas'],
                        ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'icon' => 'tune', 'label' => 'Sambutan & Visi-Misi'],
                    ];
                @endphp

                <nav aria-label="Menu admin" class="flex flex-col gap-gutter-xs">
                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['pattern']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @click="sidebarOpen = false"
                            class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-DEFAULT text-label-lg transition-colors duration-state-change {{ $active ? 'bg-accent text-on-accent' : 'text-light-on-primary/90 hover:bg-light-on-primary/10' }}"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    <a href="{{ route('home') }}" class="mt-2 flex items-center gap-gutter-sm px-3 py-2.5 rounded-DEFAULT text-light-on-primary/90 hover:bg-light-on-primary/10 text-label-lg border-t border-light-on-primary/15 pt-3">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                        <span>Beranda Situs</span>
                    </a>
                </nav>
            </div>

            <div class="pt-gutter-md border-t border-light-on-primary/15 flex flex-col gap-gutter-sm">
                <div class="px-2">
                    <p class="text-label-md text-light-on-primary truncate">{{ auth()->user()?->name }}</p>
                    <p class="text-body-sm text-light-primary-container truncate">{{ auth()->user()?->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-gutter-sm px-3 py-2 rounded-DEFAULT text-light-on-primary/90 hover:bg-light-on-primary/10 text-label-md"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-light-surface border-b border-light-outline-variant px-page-margin md:px-gutter-lg h-16 flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu sidebar"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 shrink-0 rounded-DEFAULT border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="font-headline text-title-md sm:text-headline-sm text-light-primary truncate">
                        @yield('page_title', 'Dashboard Pengelola')
                    </h1>
                </div>

                @yield('header_action')
            </header>

            <main class="flex-1 p-page-margin md:p-gutter-lg flex flex-col gap-gutter-lg min-w-0">
                @if (session('status'))
                    <div role="status" class="p-gutter-md rounded-DEFAULT bg-success-container text-on-success-container border border-success/20 text-body-md">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="p-gutter-md rounded-DEFAULT bg-light-error-container text-light-on-error-container text-body-md">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
