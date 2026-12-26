<?php

namespace Tests\Feature;

use App\Models\Alumnus;
use App\Models\StudyProgram;
use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlumniTest extends TestCase
{
    use RefreshDatabase;

    public function test_alumni_directory_renders_and_paginates_public_alumni_only(): void
    {
        $this->seed(PortalSeeder::class);

        $response = $this->get('/alumni');
        $response->assertStatus(200);
        $response->assertSee('Direktori Alumni');
        $response->assertSee('Menampilkan 1–6 dari 9 profil alumni');
        $response->assertDontSee('Alumni Privat (Contoh)');

        $page2 = $this->get('/alumni?page=2');
        $page2->assertStatus(200);
        $page2->assertSee('Menampilkan 7–9 dari 9 profil alumni');
        $page2->assertDontSee('Alumni Privat (Contoh)');
    }

    public function test_non_public_alumni_are_never_displayed(): void
    {
        $program = StudyProgram::query()->create([
            'name' => 'Teknik Informatika',
            'degree' => 'S1',
            'description' => 'Program studi contoh.',
        ]);

        Alumnus::query()->create([
            'name' => 'Alumni Publik Terlihat',
            'study_program_id' => $program->id,
            'graduation_year' => 2024,
            'occupation' => 'Developer',
            'company' => 'PT Publik',
            'is_public' => true,
        ]);

        Alumnus::query()->create([
            'name' => 'Alumni Rahasia Tersembunyi',
            'study_program_id' => $program->id,
            'graduation_year' => 2024,
            'occupation' => 'Developer',
            'company' => 'PT Rahasia',
            'is_public' => false,
        ]);

        $response = $this->get('/alumni');
        $response->assertStatus(200);
        $response->assertSee('Alumni Publik Terlihat');
        $response->assertDontSee('Alumni Rahasia Tersembunyi');

        // Bahkan saat dicari langsung berdasarkan nama, alumni privat tidak boleh muncul
        $searchResponse = $this->get('/alumni?q=Rahasia');
        $searchResponse->assertStatus(200);
        $searchResponse->assertDontSee('Alumni Rahasia Tersembunyi');
        $searchResponse->assertSee('Menampilkan 0 profil alumni');
    }

    public function test_case_insensitive_search_and_filters_work(): void
    {
        $this->seed(PortalSeeder::class);

        $search = $this->get('/alumni?q=RAKA%20PRATAMA');
        $search->assertStatus(200);
        $search->assertSee('Raka Pratama');
        $search->assertDontSee('Siti Rahmawati');

        $ti = StudyProgram::query()->where('name', 'Teknik Informatika')->firstOrFail();
        $filterProdi = $this->get('/alumni?prodi='.$ti->id);
        $filterProdi->assertStatus(200);
        $filterProdi->assertSee('Raka Pratama');
        $filterProdi->assertSee('Sinta Dewi Anggraini');
        $filterProdi->assertDontSee('Siti Rahmawati');

        $filterYear = $this->get('/alumni?tahun=2025');
        $filterYear->assertStatus(200);
        $filterYear->assertSee('Sinta Dewi Anggraini');
        $filterYear->assertDontSee('Raka Pratama');
    }
}
