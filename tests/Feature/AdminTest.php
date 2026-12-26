<?php

namespace Tests\Feature;

use App\Models\Alumnus;
use App\Models\JobVacancy;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_routes(): void
    {
        $routes = [
            '/admin',
            '/admin/lowongan',
            '/admin/alumni',
            '/admin/berita',
            '/admin/pengumuman',
            '/admin/program-studi',
            '/admin/fasilitas',
            '/admin/pengaturan',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }

        $this->post('/admin/lowongan', [
            'title' => 'Test',
        ])->assertRedirect('/login');
    }

    public function test_register_route_is_not_available(): void
    {
        $this->get('/register')->assertStatus(404);
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::query()->create([
            'name' => 'Admin Uji',
            'email' => 'admin.uji@contoh-nusantara.ac.id',
            'password' => Hash::make('rahasia-uji-123'),
        ]);

        $this->get('/login')->assertStatus(200);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia-uji-123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertStatus(200);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::query()->create([
            'name' => 'Admin Uji',
            'email' => 'limit@contoh-nusantara.ac.id',
            'password' => Hash::make('benar-123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'limit@contoh-nusantara.ac.id',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $blocked = $this->post('/login', [
            'email' => 'limit@contoh-nusantara.ac.id',
            'password' => 'benar-123',
        ]);

        $blocked->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_crud_job_vacancy_and_update_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/lowongan', [
            'title' => 'Developer Laravel',
            'company' => 'PT Nusantara Uji',
            'location' => 'Jakarta',
            'type' => 'Penuh Waktu',
            'description' => 'Membangun aplikasi web.',
            'deadline' => '2027-03-01',
        ])->assertRedirect('/admin/lowongan');

        $job = JobVacancy::query()->where('title', 'Developer Laravel')->firstOrFail();

        $this->actingAs($user)->put('/admin/lowongan/'.$job->id, [
            'title' => 'Senior Developer Laravel',
            'company' => 'PT Nusantara Uji',
            'location' => 'Bandung',
            'type' => 'Kontrak',
            'description' => 'Memimpin pengembangan API.',
            'deadline' => '2027-04-01',
        ])->assertRedirect('/admin/lowongan');

        $this->assertDatabaseHas('job_vacancies', [
            'id' => $job->id,
            'title' => 'Senior Developer Laravel',
            'location' => 'Bandung',
        ]);

        $this->actingAs($user)->delete('/admin/lowongan/'.$job->id)
            ->assertRedirect('/admin/lowongan');

        $this->assertDatabaseMissing('job_vacancies', ['id' => $job->id]);

        $this->actingAs($user)->put('/admin/pengaturan', [
            'greeting_subtitle' => 'Sambutan Baru',
            'greeting_title' => 'Judul Baru',
            'greeting_body' => 'Isi sambutan baru.',
            'greeting_author' => 'Dr. Contoh',
            'greeting_role' => 'Kepala Pusat Karier',
            'vision_text' => 'Visi baru portal.',
            'mission_text' => "Misi satu\nMisi dua",
        ])->assertRedirect('/admin/pengaturan');

        $this->assertSame('Visi baru portal.', Setting::query()->where('key', 'vision_text')->value('value'));
    }

    public function test_news_image_rejects_invalid_format_or_oversized_file(): void
    {
        $user = User::factory()->create();

        $invalidFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $this->actingAs($user)->post('/admin/berita', [
            'title' => 'Berita Uji',
            'body' => 'Konten berita uji.',
            'image' => $invalidFile,
        ])->assertSessionHasErrors('image');

        $oversized = UploadedFile::fake()->create('besar.jpg', 2500, 'image/jpeg');
        $this->actingAs($user)->post('/admin/berita', [
            'title' => 'Berita Uji Besar',
            'body' => 'Konten berita uji.',
            'image' => $oversized,
        ])->assertSessionHasErrors('image');
    }

    public function test_study_program_with_alumni_cannot_be_deleted(): void
    {
        $user = User::factory()->create();

        $programWithAlumni = StudyProgram::query()->create([
            'name' => 'Teknik Sipil',
            'degree' => 'S1',
            'description' => 'Program studi dengan alumni.',
        ]);

        $alumnus = Alumnus::query()->create([
            'name' => 'Alumni Terkait',
            'study_program_id' => $programWithAlumni->id,
            'graduation_year' => 2024,
            'is_public' => true,
        ]);

        $this->actingAs($user)
            ->delete('/admin/program-studi/'.$programWithAlumni->id)
            ->assertRedirect('/admin/program-studi')
            ->assertSessionHasErrors('study_program');

        $this->assertDatabaseHas('study_programs', ['id' => $programWithAlumni->id]);
        $this->assertDatabaseHas('alumni', ['id' => $alumnus->id]);

        $emptyProgram = StudyProgram::query()->create([
            'name' => 'Program Studi Kosong',
            'degree' => 'S1',
            'description' => 'Belum ada alumni.',
        ]);

        $this->actingAs($user)
            ->delete('/admin/program-studi/'.$emptyProgram->id)
            ->assertRedirect('/admin/program-studi')
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('study_programs', ['id' => $emptyProgram->id]);
    }
}
