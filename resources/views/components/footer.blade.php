<footer class="bg-light-primary text-light-on-primary border-t border-light-primary-container/20">
    <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-lg py-gutter-lg md:py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT bg-accent text-on-accent shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">school</span>
                </span>
                <span class="font-headline text-title-md text-light-on-primary">Pusat Karier &amp; Alumni</span>
            </div>
            <p class="text-body-md text-light-primary-container max-w-sm">
                Unit Pelaksana Teknis Pengembangan Karier dan Hubungan Alumni Universitas Nusantara.
            </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-xs">
            <h3 class="text-label-lg text-accent mb-1">Tautan Cepat</h3>
            <a href="{{ route('home') }}" class="text-body-md text-light-primary-container hover:text-accent">Beranda</a>
            <a href="{{ route('jobs.index') }}" class="text-body-md text-light-primary-container hover:text-accent">Daftar Lowongan</a>
            <a href="{{ route('alumni.index') }}" class="text-body-md text-light-primary-container hover:text-accent">Direktori Alumni</a>
            <a href="{{ route('login') }}" class="text-body-md text-light-primary-container hover:text-accent">Login Admin</a>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-xs">
            <h3 class="text-label-lg text-accent mb-1">Kontak Layanan</h3>
            <p class="text-body-md text-light-primary-container">Gedung Rektorat Lt. 2, Jl. Pendidikan No. 45, Jakarta Selatan</p>
            <p class="text-body-md text-light-primary-container">Email: karier@univ-nusantara.ac.id</p>
            <p class="text-body-md text-light-primary-container">Jam Layanan: Senin–Jumat, 08.00–16.00 WIB</p>
        </div>
    </div>

    <div class="border-t border-light-on-primary/15 px-page-margin py-gutter-md text-center">
        <p class="text-body-sm text-light-primary-container">
            © {{ date('Y') }} Pusat Karier &amp; Alumni Universitas Nusantara. Seluruh hak cipta dilindungi.
        </p>
    </div>
</footer>
