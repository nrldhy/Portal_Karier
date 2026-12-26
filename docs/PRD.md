# PRD: Portal Pusat Karier dan Alumni
Penyusun: Nurul Hidayah (C030325114), Project 24

## 1. Latar belakang dan tujuan
Mahasiswa dan alumni membutuhkan satu tempat untuk mencari lowongan kerja dan mengenal jejaring alumni. Admin membutuhkan cara mudah untuk memperbarui isinya.

## 2. Pengguna dan hak akses
| Peran | Hak akses |
|---|---|
| Pengunjung | Melihat halaman publik, mencari lowongan dan alumni |
| Admin | Login, lalu CRUD semua konten |

## 3. Fitur publik
- Beranda: hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer
- Lowongan: daftar, pencarian posisi/perusahaan, filter jenis kerja, halaman detail. Lowongan lewat batas lamaran ditandai "Ditutup".
- Direktori alumni: pencarian nama, filter program studi dan tahun lulus

## 4. Fitur admin
- Login dan logout
- CRUD lowongan, alumni, berita, pengumuman, program studi, fasilitas
- Ubah teks sambutan dan visi-misi

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password |
| jobs → `job_vacancies` | title, company, location, type, description, apply_url, deadline |
| alumni | name, study_program_id, graduation_year, occupation, company, photo, is_public |
| news | title, slug, body, image, published_at |
| announcements | title, body, published_at |
| study_programs | name, degree, description |
| facilities | name, description, image |
| settings | key, value |

Catatan: Laravel sudah memakai tabel `jobs` untuk antrean (queue), jadi tabel lowongan diberi nama `job_vacancies`.

## 6. Privasi
Hanya alumni dengan `is_public = true` yang tampil. Nomor telepon dan alamat tidak disimpan. Data contoh harus fiktif.

## 7. Kebutuhan nonfungsional
- Rapi pada lebar 360 px dan 1366 px
- Form tervalidasi, halaman admin wajib login
- Rahasia hanya di `.env`, tidak diunggah ke GitHub

## 8. Kriteria selesai
- [ ] Semua bagian beranda tampil
- [ ] Pencarian dan filter lowongan serta alumni berfungsi
- [ ] CRUD admin berfungsi dan tamu tidak bisa membukanya
- [ ] Tidak ada scroll horizontal pada 360 px
- [ ] Versi online (Vercel + Supabase) bisa dibuka tanpa login
