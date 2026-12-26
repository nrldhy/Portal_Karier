<?php

namespace Tests\Feature;

use App\Models\JobVacancy;
use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobVacancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_list_page_renders_and_paginates(): void
    {
        $this->seed(PortalSeeder::class);

        $response = $this->get('/lowongan');
        $response->assertStatus(200);
        $response->assertSee('Daftar Lowongan Kerja &amp; Magang', false);
        $response->assertSee('Menampilkan 1–6 dari 9 lowongan tersedia');

        $page2 = $this->get('/lowongan?page=2');
        $page2->assertStatus(200);
        $page2->assertSee('Menampilkan 7–9 dari 9 lowongan tersedia');
    }

    public function test_case_insensitive_search_matches_title_and_company(): void
    {
        $this->seed(PortalSeeder::class);

        $byTitle = $this->get('/lowongan?q=ANALIS%20DATA');
        $byTitle->assertStatus(200);
        $byTitle->assertSee('Analis Data Bisnis (Junior)');

        $byCompany = $this->get('/lowongan?q=karya%20teknologi');
        $byCompany->assertStatus(200);
        $byCompany->assertSee('Backend Engineer (Laravel)');
    }

    public function test_filter_by_job_type_works(): void
    {
        $this->seed(PortalSeeder::class);

        $response = $this->get('/lowongan?jenis=Magang');
        $response->assertStatus(200);
        $response->assertSee('Magang UI/UX Designer');
        $response->assertSee('Magang Analis Keamanan Siber');
        $response->assertDontSee('Backend Engineer (Laravel)');
    }

    public function test_job_detail_shows_open_and_closed_status_based_on_deadline(): void
    {
        $openJob = JobVacancy::query()->create([
            'title' => 'Posisi Aktif Contoh',
            'company' => 'PT Contoh Maju',
            'location' => 'Jakarta',
            'type' => 'Penuh Waktu',
            'description' => 'Deskripsi posisi aktif.',
            'apply_url' => 'https://karier.contoh-nusantara.id/aktif',
            'deadline' => now()->addDays(10)->toDateString(),
        ]);

        $closedJob = JobVacancy::query()->create([
            'title' => 'Posisi Tutup Contoh',
            'company' => 'PT Contoh Lama',
            'location' => 'Bandung',
            'type' => 'Kontrak',
            'description' => 'Deskripsi posisi tutup.',
            'apply_url' => 'https://karier.contoh-nusantara.id/tutup',
            'deadline' => now()->subDays(2)->toDateString(),
        ]);

        $openResponse = $this->get('/lowongan/'.$openJob->id);
        $openResponse->assertStatus(200);
        $openResponse->assertSee('Posisi Aktif Contoh');
        $openResponse->assertSee('Dibuka');
        $openResponse->assertSee('Lamar Sekarang');

        $closedResponse = $this->get('/lowongan/'.$closedJob->id);
        $closedResponse->assertStatus(200);
        $closedResponse->assertSee('Posisi Tutup Contoh');
        $closedResponse->assertSee('Ditutup');
        $closedResponse->assertSee('Pendaftaran Ditutup');
    }
}
