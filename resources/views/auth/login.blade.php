<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Portal Admin — Pusat Karier &amp; Alumni Universitas Nusantara</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased overflow-x-hidden">
    <main class="min-h-screen flex flex-col items-center justify-center p-page-margin md:p-gutter-lg gap-gutter-lg">
        <div class="w-full max-w-md bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
            <!-- Header -->
            <div class="flex flex-col items-center text-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-md bg-light-primary text-accent">
                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">school</span>
                </span>
                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-headline text-headline-md text-light-primary">Masuk Portal Admin</h1>
                    <p class="text-body-md text-light-on-surface-variant">Pusat Karier &amp; Alumni Universitas Nusantara</p>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-gutter-md rounded-DEFAULT bg-light-error-container text-light-on-error-container text-body-md">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('login.submit') }}" method="post" class="flex flex-col gap-gutter-md" x-data="{ showPassword: false }">
                @csrf

                <label class="flex flex-col gap-gutter-xs w-full">
                    <span class="text-label-md text-light-on-surface">Email Pengelola</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">mail</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            inputmode="email"
                            placeholder="admin@univ-nusantara.ac.id"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </div>
                </label>

                <label class="flex flex-col gap-gutter-xs w-full">
                    <span class="text-label-md text-light-on-surface">Kata Sandi</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">lock</span>
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-10 pr-10 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-2.5 text-light-on-surface-variant hover:text-light-primary p-1"
                        >
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                        </button>
                    </div>
                </label>

                <div class="flex items-center justify-between gap-gutter-sm">
                    <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                            class="rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary"
                        >
                        <span class="text-body-sm text-light-on-surface-variant">Ingat sesi saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label hover:opacity-90 transition-colors duration-state-change"
                >
                    <span class="text-label-lg">Masuk ke Dashboard</span>
                </button>
            </form>

            <div class="pt-gutter-sm border-t border-light-outline-variant text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs text-label-md text-light-primary hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda Portal</span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
