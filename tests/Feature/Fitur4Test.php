<?php

namespace Tests\Feature;

use App\Models\ReportArchive;
use App\Models\Submission;
use App\Models\SubmissionVersion;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Fitur4Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function createUserWithRole(string $role, string $email): User
    {
        $user = User::factory()->create(['email' => $email]);
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    public function test_mahasiswa_can_upload_and_download_submission_version_and_others_are_forbidden(): void
    {
        Storage::fake('local');

        $owner = $this->createUserWithRole('mahasiswa', 'owner@test.com');
        $other = $this->createUserWithRole('mahasiswa', 'other@test.com');
        $dosen = $this->createUserWithRole('dosen', 'dosen@test.com');

        $submission = Submission::create([
            'user_id'         => $owner->id,
            'dosen_id'        => $dosen->id,
            'title'           => 'Proposal MKWK Uji',
            'type'            => 'proposal',
            'status'          => 'dikirim',
            'current_version' => 0,
            'is_archived'     => false,
        ]);

        // Upload ditolak jika ukuran melebihi 5 MB (5120 KB)
        $oversized = UploadedFile::fake()->create('terlalu-besar.pdf', 6000, 'application/pdf');
        $this->actingAs($owner)
            ->post(route('versions.store', $submission), ['document' => $oversized])
            ->assertSessionHasErrors('document');

        // Upload valid
        $validFile = UploadedFile::fake()->create('proposal-v1.pdf', 500, 'application/pdf');
        $this->actingAs($owner)
            ->post(route('versions.store', $submission), [
                'document' => $validFile,
                'note'     => 'Versi pertama',
            ])
            ->assertRedirect(route('versions.show', $submission));

        $submission->refresh();
        $this->assertSame(1, (int) $submission->current_version);

        $version = SubmissionVersion::firstOrFail();
        Storage::disk('local')->assertExists($version->file_path);

        // Pemilik dan dosen bisa melihat & mengunduh; mahasiswa lain ditolak (403)
        $this->actingAs($owner)->get(route('versions.show', $submission))->assertOk()->assertSee('proposal-v1.pdf');
        $this->actingAs($dosen)->get(route('versions.download', $version))->assertOk();
        $this->actingAs($other)->get(route('versions.show', $submission))->assertForbidden();
        $this->actingAs($other)->get(route('versions.download', $version))->assertForbidden();
    }

    public function test_report_archive_crud_search_unique_ignore_and_summary(): void
    {
        Storage::fake('local');

        $admin = $this->createUserWithRole('admin', 'admin@test.com');
        $mhs = $this->createUserWithRole('mahasiswa', 'mhs@test.com');

        // Mahasiswa tidak boleh mengakses halaman tambah arsip
        $this->actingAs($mhs)->get(route('archives.create'))->assertForbidden();

        // Admin menambah arsip (published & draft)
        $this->actingAs($admin)->post(route('archives.store'), [
            'title'        => 'Laporan PJBL Pancasila 2025',
            'category'     => 'Pancasila',
            'year'         => 2025,
            'author_name'  => 'Kelompok 6',
            'description'  => 'Penelitian literasi digital.',
            'file'         => UploadedFile::fake()->create('arsip-1.pdf', 400, 'application/pdf'),
            'is_published' => '1',
        ])->assertRedirect(route('archives.index'));

        $this->actingAs($admin)->post(route('archives.store'), [
            'title'       => 'Draft Rahasia 2024',
            'category'    => 'Kewarganegaraan',
            'year'        => 2024,
            'author_name' => 'Kelompok 2',
            'file'        => UploadedFile::fake()->create('arsip-2.pdf', 800, 'application/pdf'),
        ])->assertRedirect(route('archives.index'));

        $published = ReportArchive::where('title', 'Laporan PJBL Pancasila 2025')->firstOrFail();

        // Update dengan judul yang sama harus lolos (Rule::unique()->ignore)
        $this->actingAs($admin)->put(route('archives.update', $published), [
            'title'        => 'Laporan PJBL Pancasila 2025',
            'category'     => 'Pancasila',
            'year'         => 2025,
            'author_name'  => 'Kelompok 6 Revisi',
            'is_published' => '1',
        ])->assertRedirect(route('archives.show', $published));

        // Mahasiswa hanya melihat arsip yang dipublikasikan & dapat mencari berdasarkan kata kunci
        $this->actingAs($mhs)
            ->get(route('archives.index', ['q' => 'Pancasila']))
            ->assertOk()
            ->assertSee('Laporan PJBL Pancasila 2025')
            ->assertDontSee('Draft Rahasia 2024');

        // Unduh arsip menambah download_count
        $this->actingAs($mhs)->get(route('archives.download', $published))->assertOk();
        $this->assertSame(1, (int) $published->fresh()->download_count);

        // Ringkasan agregat Eloquent
        $this->actingAs($mhs)
            ->get(route('archives.summary'))
            ->assertOk()
            ->assertSee('Ringkasan Statistik Arsip PJBL');

        // Admin menghapus arsip
        $this->actingAs($admin)->delete(route('archives.destroy', $published))->assertRedirect(route('archives.index'));
        $this->assertDatabaseMissing('report_archives', ['id' => $published->id]);
    }

    public function test_database_and_fitur4_seeder_are_idempotent(): void
    {
        Storage::fake('local');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, SubmissionVersion::count());
        $this->assertSame(5, ReportArchive::count());
    }
}
