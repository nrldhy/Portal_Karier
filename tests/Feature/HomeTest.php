<?php

namespace Tests\Feature;

use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_all_seeded_sections(): void
    {
        $this->seed(PortalSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pusat Karier &amp; Alumni', false);
        $response->assertSee('Jembatan Menuju Karier Profesional dan Jejaring Alumni Unggul');
        $response->assertSee('Prof. Dr. Hendra Wijaya, M.Sc.');
        $response->assertSee('Nusantara Career Expo 2026 Hadirkan 65 Perusahaan Nasional dan Multinasional');
        $response->assertSee('Pengisian Tracer Study Lulusan Tahun 2025–2026');
        $response->assertSee('Teknik Informatika (S1)');
        $response->assertSee('Ruang Konseling Karier');
    }
}
