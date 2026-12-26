Baca AGENTS.md, docs/PRD.md, dan design/DESIGN.md.

Tahap 1: buat Beranda publik saja.
- Ikuti design/screens/desktop/01-beranda.html dan design/screens/mobile/01-beranda.html, gabungkan menjadi satu halaman responsif.
- Buat layout Blade dan komponen untuk navbar, footer, dan kartu.
- Pakai Tailwind lewat Vite, bukan CDN. Menu mobile memakai Alpine.js.
- Buat migration, model, dan seeder data fiktif untuk bagian beranda sesuai PRD. Tabel lowongan bernama job_vacancies.
- Data di beranda diambil dari database.
- Jangan buat halaman lain atau admin dulu.
Setelah selesai, jelaskan berkas yang dibuat dan perintah yang harus saya jalankan.

Tahap 2: buat halaman Daftar Lowongan dan Detail Lowongan sesuai design/screens nomor 02 dan 03 (desktop dan mobile), memakai layout dan komponen yang sudah ada.
- Pencarian posisi/perusahaan (tidak membedakan huruf besar-kecil, jalan di MySQL dan PostgreSQL), filter jenis kerja, dan pagination harus berfungsi, termasuk dari form di beranda.
- Status "Dibuka"/"Ditutup" dihitung dari deadline.
- Simpan semua gambar di folder public. Ganti foto yang memuat logo atau merek nyata dengan foto tanpa logo atau placeholder.
- Jangan buat direktori alumni atau admin dulu.
Setelah selesai, jelaskan berkas yang dibuat dan cara mengujinya.

Tahap 3: buat halaman Direktori Alumni sesuai design/screens nomor 04 (desktop dan mobile), memakai layout dan komponen yang sudah ada.
- Pencarian nama (tidak membedakan huruf besar-kecil, jalan di MySQL dan PostgreSQL), filter program studi dan tahun lulus, serta pagination harus berfungsi.
- Hanya alumni dengan is_public = true yang tampil. Jangan tampilkan telepon atau alamat.
- Data alumni fiktif, gambar disimpan di folder public.
- Buat tes bahwa alumni yang tidak publik tidak muncul.
- Jangan buat admin dulu.
Setelah selesai, jelaskan berkas yang dibuat dan cara mengujinya.

Tahap 4: buat login dan halaman admin sesuai design/screens/desktop nomor 05 dan 06.
- Login dan logout bawaan Laravel (tanpa registrasi), dengan pembatasan percobaan login.
- Semua rute /admin hanya untuk yang sudah login.
- CRUD lowongan, alumni, berita, pengumuman, program studi, dan fasilitas, serta ubah teks sambutan dan visi-misi.
- Validasi dengan Form Request. Ada konfirmasi sebelum menghapus.
- Unggahan gambar hanya jpg/png/webp maksimal 2 MB.
- Buat seeder akun admin yang membaca ADMIN_EMAIL dan ADMIN_PASSWORD dari .env. Jangan tulis password di kode.
- Admin juga harus rapi di lebar 360 px.
- Buat tes bahwa tamu tidak bisa membuka /admin.
Jelaskan cara menjalankan dan mengujinya.