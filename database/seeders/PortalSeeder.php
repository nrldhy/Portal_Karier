<?php

namespace Database\Seeders;

use App\Models\Alumnus;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\JobVacancy;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Teknik Informatika',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Komputer',
                'accreditation' => 'Akreditasi Unggul',
                'description' => '94% lulusan terserap di sektor teknologi informasi dan rekayasa perangkat lunak dalam 6 bulan.',
            ],
            [
                'name' => 'Manajemen Bisnis',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ekonomi & Bisnis',
                'accreditation' => 'Akreditasi Unggul',
                'description' => '91% alumni berkarier sebagai analis bisnis, manajemen produk, dan wirausaha mandiri.',
            ],
            [
                'name' => 'Akuntansi',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ekonomi & Bisnis',
                'accreditation' => 'Akreditasi A',
                'description' => '90% lulusan bekerja di kantor akuntan publik, perbankan nasional, dan konsultan pajak.',
            ],
            [
                'name' => 'Teknik Industri',
                'degree' => 'S1',
                'faculty' => 'Fakultas Teknik',
                'accreditation' => 'Akreditasi Unggul',
                'description' => '89% lulusan bergabung di manufaktur otomotif, rantai pasok, dan manajemen operasi.',
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'degree' => 'S1',
                'faculty' => 'Fakultas Seni & Desain',
                'accreditation' => 'Akreditasi A',
                'description' => '88% lulusan berkarya di agensi kreatif, desain produk digital, dan studio media.',
            ],
            [
                'name' => 'Sistem Informasi',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Komputer',
                'accreditation' => 'Akreditasi Unggul',
                'description' => '93% lulusan terserap sebagai analis sistem, konsultan ERP, dan manajer proyek TI.',
            ],
        ];

        $programModels = [];
        foreach ($programs as $program) {
            $programModels[$program['name']] = StudyProgram::query()->updateOrCreate(
                ['name' => $program['name'], 'degree' => $program['degree']],
                $program
            );
        }

        $vacancies = [
            [
                'title' => 'Analis Data Bisnis (Junior)',
                'company' => 'PT Nusantara Digital Finance',
                'location' => 'Jakarta Selatan',
                'type' => 'Penuh Waktu',
                'description' => 'Mengolah data transaksi dan menyusun laporan kinerja bisnis berbasis SQL serta dasbor analitik.',
                'apply_url' => 'https://karier.contoh-nusantara.id/analis-data',
                'deadline' => '2027-02-15',
            ],
            [
                'title' => 'Backend Engineer (Laravel)',
                'company' => 'PT Karya Teknologi Mandiri',
                'location' => 'Bandung (Hibrida)',
                'type' => 'Penuh Waktu',
                'description' => 'Mengembangkan API dan layanan web berbasis Laravel serta PostgreSQL untuk platform pendidikan.',
                'apply_url' => 'https://karier.contoh-nusantara.id/backend-laravel',
                'deadline' => '2027-02-28',
            ],
            [
                'title' => 'Magang UI/UX Designer',
                'company' => 'Studio Kreasi Nusantara',
                'location' => 'Yogyakarta',
                'type' => 'Magang',
                'description' => 'Membantu riset pengguna, pembuatan prototipe antarmuka, dan pengujian kegunaan produk digital.',
                'apply_url' => 'https://karier.contoh-nusantara.id/magang-uiux',
                'deadline' => '2027-01-30',
            ],
            [
                'title' => 'Management Trainee Operasional',
                'company' => 'PT Logistik Sejahtera Tbk',
                'location' => 'Surabaya',
                'type' => 'Penuh Waktu',
                'description' => 'Program akselerasi karier 12 bulan untuk lulusan baru di bidang rantai pasok dan operasi.',
                'apply_url' => 'https://karier.contoh-nusantara.id/mt-operasional',
                'deadline' => '2027-03-10',
            ],
            [
                'title' => 'Staf Audit Internal',
                'company' => 'KAP Pratama & Rekan',
                'location' => 'Jakarta Pusat',
                'type' => 'Kontrak',
                'description' => 'Melaksanakan pemeriksaan laporan keuangan dan kepatuhan proses bisnis klien korporasi.',
                'apply_url' => 'https://karier.contoh-nusantara.id/audit-internal',
                'deadline' => '2027-02-20',
            ],
            [
                'title' => 'Asisten Riset Sistem Informasi',
                'company' => 'Pusat Inovasi Kampus Nusantara',
                'location' => 'Jakarta Selatan',
                'type' => 'Paruh Waktu',
                'description' => 'Mendukung pengumpulan data dan dokumentasi sistem informasi akademik terpadu.',
                'apply_url' => 'https://karier.contoh-nusantara.id/asisten-riset',
                'deadline' => '2026-12-01',
            ],
            [
                'title' => 'Desainer Konten & Antarmuka',
                'company' => 'Studio Kreasi Nusantara',
                'location' => 'Yogyakarta · Jarak Jauh',
                'type' => 'Paruh Waktu',
                'description' => 'Merancang materi komunikasi visual kampanye edukasi serta prototipe komponen UI untuk klien UMKM digital.',
                'apply_url' => 'https://karier.contoh-nusantara.id/desainer-konten',
                'deadline' => '2027-02-05',
            ],
            [
                'title' => 'Insinyur Kendali Mutu Produksi',
                'company' => 'PT Manufaktur Presisi Nusantara',
                'location' => 'Bekasi',
                'type' => 'Kontrak',
                'description' => 'Mengevaluasi standar kualitas lini perakitan, menganalisis cacat komponen, dan menyusun perbaikan proses kerja.',
                'apply_url' => 'https://karier.contoh-nusantara.id/kendali-mutu',
                'deadline' => '2026-12-20',
            ],
            [
                'title' => 'Magang Analis Keamanan Siber',
                'company' => 'PT Siber Aman Indonesia',
                'location' => 'Jakarta Selatan',
                'type' => 'Magang',
                'description' => 'Membantu pemantauan log keamanan, pengujian kerentanan aplikasi web, dan penyusunan laporan insiden.',
                'apply_url' => 'https://karier.contoh-nusantara.id/magang-siber',
                'deadline' => '2027-03-01',
            ],
        ];

        foreach ($vacancies as $vacancy) {
            JobVacancy::query()->updateOrCreate(
                ['title' => $vacancy['title'], 'company' => $vacancy['company']],
                $vacancy
            );
        }

        $alumniData = [
            [
                'name' => 'Raka Pratama',
                'study_program_id' => $programModels['Teknik Informatika']->id,
                'graduation_year' => 2023,
                'occupation' => 'Software Engineer',
                'company' => 'PT Karya Teknologi Mandiri',
                'photo' => 'images/alumni/alumni-2.jpg',
                'is_public' => true,
            ],
            [
                'name' => 'Siti Rahmawati',
                'study_program_id' => $programModels['Manajemen Bisnis']->id,
                'graduation_year' => 2022,
                'occupation' => 'Product Manager',
                'company' => 'PT Nusantara Digital Finance',
                'photo' => 'images/alumni/alumni-1.jpg',
                'is_public' => true,
            ],
            [
                'name' => 'Bima Sakti Nugroho',
                'study_program_id' => $programModels['Akuntansi']->id,
                'graduation_year' => 2021,
                'occupation' => 'Senior Auditor',
                'company' => 'KAP Pratama & Rekan',
                'photo' => null,
                'is_public' => true,
            ],
            [
                'name' => 'Dina Kusuma',
                'study_program_id' => $programModels['Teknik Industri']->id,
                'graduation_year' => 2024,
                'occupation' => 'Supply Chain Analyst',
                'company' => 'PT Logistik Sejahtera Tbk',
                'photo' => 'images/alumni/alumni-3.jpg',
                'is_public' => true,
            ],
            [
                'name' => 'Fajar Hidayat',
                'study_program_id' => $programModels['Desain Komunikasi Visual']->id,
                'graduation_year' => 2023,
                'occupation' => 'Brand & UI Designer',
                'company' => 'Studio Kreasi Nusantara',
                'photo' => null,
                'is_public' => true,
            ],
            [
                'name' => 'Nadia Putri Utami',
                'study_program_id' => $programModels['Sistem Informasi']->id,
                'graduation_year' => 2022,
                'occupation' => 'ERP Consultant',
                'company' => 'PT Solusi Bisnis Terpadu',
                'photo' => null,
                'is_public' => true,
            ],
            [
                'name' => 'Dimas Arya Wijaya',
                'study_program_id' => $programModels['Manajemen Bisnis']->id,
                'graduation_year' => 2024,
                'occupation' => 'Assistant Brand Manager',
                'company' => 'PT Cipta Pangan Nusantara',
                'photo' => null,
                'is_public' => true,
            ],
            [
                'name' => 'Reza Maulana Hakim',
                'study_program_id' => $programModels['Teknik Industri']->id,
                'graduation_year' => 2023,
                'occupation' => 'Quality Control Engineer',
                'company' => 'PT Manufaktur Presisi Nusantara',
                'photo' => null,
                'is_public' => true,
            ],
            [
                'name' => 'Sinta Dewi Anggraini',
                'study_program_id' => $programModels['Teknik Informatika']->id,
                'graduation_year' => 2025,
                'occupation' => 'Junior Data Engineer',
                'company' => 'PT Siber Aman Indonesia',
                'photo' => null,
                'is_public' => true,
            ],
            [
                'name' => 'Alumni Privat (Contoh)',
                'study_program_id' => $programModels['Teknik Informatika']->id,
                'graduation_year' => 2024,
                'occupation' => 'Data Analyst',
                'company' => 'PT Contoh Privat',
                'photo' => null,
                'is_public' => false,
            ],
        ];

        foreach ($alumniData as $alumnus) {
            Alumnus::query()->updateOrCreate(
                ['name' => $alumnus['name'], 'graduation_year' => $alumnus['graduation_year']],
                $alumnus
            );
        }

        $newsItems = [
            [
                'title' => 'Nusantara Career Expo 2026 Hadirkan 65 Perusahaan Nasional dan Multinasional',
                'slug' => 'nusantara-career-expo-2026',
                'category' => 'Agenda Utama',
                'body' => 'Bursa kerja tahunan Universitas Nusantara kembali digelar di Gedung Serbaguna dengan sesi wawancara langsung dan lokakarya persiapan karier.',
                'image' => 'images/news-career-fair.jpg',
                'published_at' => '2026-12-22 09:00:00',
            ],
            [
                'title' => 'Pelatihan Sertifikasi Analis Data bagi Mahasiswa Tingkat Akhir',
                'slug' => 'pelatihan-sertifikasi-analis-data',
                'category' => null,
                'body' => 'Diikuti oleh 180 peserta lintas fakultas bersama mentor alumni industri teknologi.',
                'image' => null,
                'published_at' => '2026-12-18 10:00:00',
            ],
            [
                'title' => 'Temu Alumni Lintas Angkatan Bahas Kurikulum Berbasis Industri',
                'slug' => 'temu-alumni-lintas-angkatan',
                'category' => null,
                'body' => 'Rumusan masukan kompetensi lulusan 2027 resmi diserahkan kepada senat akademik.',
                'image' => null,
                'published_at' => '2026-12-10 14:00:00',
            ],
        ];

        foreach ($newsItems as $news) {
            News::query()->updateOrCreate(['slug' => $news['slug']], $news);
        }

        $announcements = [
            [
                'title' => 'Pengisian Tracer Study Lulusan Tahun 2025–2026',
                'badge_label' => 'Pendaftaran Dibuka',
                'badge_variant' => 'success',
                'body' => 'Alumni diharapkan melengkapi data status pekerjaan paling lambat 31 Januari 2027.',
                'published_at' => '2026-12-26 08:00:00',
            ],
            [
                'title' => 'Rekrutmen Kampus PT Nusantara Digital Finance (Batch I)',
                'badge_label' => 'Batas Waktu',
                'badge_variant' => 'warning',
                'body' => 'Unggah berkas CV dan transkrip nilai melalui portal lowongan sebelum 10 Januari 2027.',
                'published_at' => '2026-12-20 09:00:00',
            ],
            [
                'title' => 'Jadwal Konseling Karier & Tinjau CV Januari 2027',
                'badge_label' => 'Layanan',
                'badge_variant' => 'primary',
                'body' => 'Reservasi sesi tatap muka atau daring dibuka setiap hari Senin dan Rabu.',
                'published_at' => '2026-12-14 09:00:00',
            ],
            [
                'title' => 'Program Magang Bersertifikat Mitra Industri Semester Genap',
                'badge_label' => 'Beasiswa',
                'badge_variant' => 'accent',
                'body' => 'Terbuka untuk mahasiswa semester 6 dan 7 dari seluruh program studi S1.',
                'published_at' => '2026-12-05 09:00:00',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::query()->updateOrCreate(['title' => $announcement['title']], $announcement);
        }

        $facilities = [
            [
                'name' => 'Ruang Konseling Karier',
                'icon' => 'forum',
                'description' => 'Konsultasi privat bersama konselor bersertifikat untuk penyusunan CV dan rencana karier.',
                'image' => 'images/facility-counseling.jpg',
            ],
            [
                'name' => 'Bilik Wawancara Kampus',
                'icon' => 'meeting_room',
                'description' => 'Ruang kedap suara berfasilitas konferensi video untuk seleksi kerja jarak jauh.',
                'image' => null,
            ],
            [
                'name' => 'Aula Seminar Industri',
                'icon' => 'co_present',
                'description' => 'Ruang berkapasitas 200 kursi untuk kuliah tamu praktisi dan presentasi perusahaan.',
                'image' => null,
            ],
            [
                'name' => 'Inkubator Wirausaha',
                'icon' => 'hub',
                'description' => 'Ruang kerja bersama dan pendampingan bisnis bagi rintisan mahasiswa serta alumni.',
                'image' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['name' => $facility['name']], $facility);
        }

        $settings = [
            'greeting_subtitle' => 'Sambutan Kepala Pusat Karier & Alumni',
            'greeting_title' => 'Mempersiapkan Lulusan Adaptif di Era Transformasi Industri',
            'greeting_body' => 'Selamat datang di portal resmi Pusat Karier dan Alumni Universitas Nusantara. Kami berkomitmen mendampingi setiap mahasiswa dan lulusan agar siap bersaing di dunia kerja global melalui bimbingan karier terstruktur, bursa kerja tahunan, serta kolaborasi erat bersama jaringan alumni di seluruh Indonesia.',
            'greeting_author' => 'Prof. Dr. Hendra Wijaya, M.Sc.',
            'greeting_role' => 'Kepala Unit Pelaksana Teknis Pusat Karier & Alumni',
            'greeting_photo' => 'images/rector-portrait.jpg',
            'vision_text' => 'Menjadi pusat layanan pengembangan karier dan jejaring alumni yang unggul, adaptif, serta terpercaya dalam menghasilkan lulusan berdaya saing global pada tahun 2030.',
            'mission_items' => json_encode([
                'Menyelenggarakan bimbingan karier, pelatihan kesiapan kerja, dan sertifikasi kompetensi.',
                'Membangun kemitraan strategis dengan dunia usaha dan industri untuk penyaluran magang dan kerja.',
                'Mengelola basis data alumni dan tracer study secara akurat sebagai umpan balik mutu pendidikan.',
            ], JSON_UNESCAPED_UNICODE),
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
