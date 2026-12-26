Baca AGENTS.md dan docs/PRD.md. Periksa proyek ini terhadap PRD, terutama keamanan admin, validasi input, dan tampilan 360 px. Jangan ubah kode dan jangan baca file .env. Laporkan temuan dalam bahasa Indonesia, urut dari yang paling penting, maksimal 10 poin.

Siapkan proyek Laravel ini untuk deploy ke Vercel lewat GitHub.
- Runtime vercel-php@0.8.0 (PHP 8.4), region fra1.
- Buat api/index.php, vercel.json, dan .vercelignore.
- Vite harus di-build dan aset di public/ (build, images) harus bisa diakses.
- Storage, view cache, dan cache lain diarahkan ke /tmp. Log ke stderr.
- Percayai proxy supaya URL memakai https.
- Database PostgreSQL Supabase lewat environment variable.
- Jangan baca .env atau .env.production, jangan tulis rahasia di file, jangan git push.
Setelah selesai, daftar nama environment variable yang harus saya isi di Vercel, tanpa nilainya.