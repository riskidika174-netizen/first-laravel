<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Database\Seeders\MahasiswaSeeder;
use Database\Seeders\ProdiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_five_students_without_crud_actions_and_index_shows_all_seeded_students(): void
    {
        $this->seed(ProdiSeeder::class);
        $this->seed(MahasiswaSeeder::class);

        $this->assertDatabaseCount('mahasiswa', 12);

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Dashboard Mahasiswa');
        $dashboard->assertSee('Putri Amelia');
        $dashboard->assertSee('Nabila Putri');
        $dashboard->assertSee('Hendra Wijaya');
        $dashboard->assertDontSee('Ahmad Fauzi');
        $dashboard->assertDontSee('Edit');
        $dashboard->assertDontSee('Hapus');

        $index = $this->get(route('mahasiswa.index'));
        $index->assertStatus(200);
        $index->assertSee('Kelola seluruh data mahasiswa');
        $index->assertSee('Ahmad Fauzi');
        $index->assertDontSee('Putri Amelia');
        $index->assertSee('Edit');
        $index->assertSee('Hapus');

        $secondPage = $this->get(route('mahasiswa.index', ['page' => 2]));
        $secondPage->assertSee('Putri Amelia');
        $secondPage->assertDontSee('Showing 1 to 10 of 12 results');
    }

    public function test_prodi_seeder_and_index_filter_and_search(): void
    {
        $this->seed(ProdiSeeder::class);
        $this->seed(MahasiswaSeeder::class);

        $ti = Prodi::where('kode_prodi', 'TI')->firstOrFail();
        $si = Prodi::where('kode_prodi', 'SI')->firstOrFail();

        $this->assertDatabaseCount('prodi', 3);

        Mahasiswa::where('nim', '202401001')->update(['prodi_id' => $ti->id]);
        Mahasiswa::where('nim', '202401002')->update(['prodi_id' => $si->id]);

        $response = $this->get(route('mahasiswa.index'));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Fauzi');
        $response->assertSee('Siti Rahmawati');
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Sistem Informasi');

        // Search by keyword
        $searchResponse = $this->get(route('mahasiswa.index', ['keyword' => 'Ahmad']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Ahmad Fauzi');
        $searchResponse->assertDontSee('Siti Rahmawati');

        // Filter by prodi_id
        $filterResponse = $this->get(route('mahasiswa.index', ['prodi_id' => $si->id]));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Siti Rahmawati');
        $filterResponse->assertDontSee('Ahmad Fauzi');
    }

    public function test_create_store_edit_update_and_unique_nim_validation(): void
    {
        $this->seed(ProdiSeeder::class);
        $this->seed(MahasiswaSeeder::class);

        $ti = Prodi::where('kode_prodi', 'TI')->firstOrFail();
        $si = Prodi::where('kode_prodi', 'SI')->firstOrFail();

        $this->get(route('mahasiswa.create'))->assertStatus(200);

        $storeResponse = $this->post(route('mahasiswa.store'), [
            'prodi_id'      => $si->id,
            'nim'           => '202401013',
            'nama'          => 'Rizky Pratama',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2003-11-08',
            'alamat'        => 'Jl. Tuanku Tambusai No. 88',
            'email'         => 'rizky.pratama@kampus.ac.id',
            'no_hp'         => '081345678910',
        ]);
        $storeResponse->assertRedirect(route('mahasiswa.index'));
        $this->assertDatabaseHas('mahasiswa', [
            'nim'      => '202401013',
            'prodi_id' => $si->id,
        ]);

        $mhs = Mahasiswa::where('nim', '202401013')->firstOrFail();

        $this->get(route('mahasiswa.edit', $mhs->id))
            ->assertStatus(200)
            ->assertSee('Rizky Pratama');

        // Updating same record with same NIM should succeed
        $updateSameNim = $this->post(route('mahasiswa.update', $mhs->id), [
            'prodi_id'      => $ti->id,
            'nim'           => '202401013',
            'nama'          => 'Rizky Pratama Updated',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2003-11-08',
            'alamat'        => 'Jl. Melati Indah No. 5',
            'email'         => 'rizky.pratama@kampus.ac.id',
            'no_hp'         => '081345678910',
        ]);
        $updateSameNim->assertRedirect(route('mahasiswa.index'));
        $this->assertDatabaseHas('mahasiswa', [
            'id'       => $mhs->id,
            'nama'     => 'Rizky Pratama Updated',
            'prodi_id' => $ti->id,
        ]);

        // Updating with another student's NIM must fail validation
        $duplicateNim = $this->post(route('mahasiswa.update', $mhs->id), [
            'prodi_id'      => $ti->id,
            'nim'           => '202401001',
            'nama'          => 'Rizky Pratama Updated',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2003-11-08',
            'alamat'        => 'Jl. Melati Indah No. 5',
            'email'         => 'rizky.pratama@kampus.ac.id',
            'no_hp'         => '081345678910',
        ]);
        $duplicateNim->assertSessionHasErrors('nim');
    }

    public function test_soft_delete_trash_restore_force_delete_and_json(): void
    {
        $this->seed(ProdiSeeder::class);
        $this->seed(MahasiswaSeeder::class);

        $ti = Prodi::where('kode_prodi', 'TI')->firstOrFail();
        $mhs = Mahasiswa::where('nim', '202401001')->firstOrFail();
        $mhs->update(['prodi_id' => $ti->id]);

        // JSON endpoint includes nested prodi
        $this->get(route('mahasiswa.json'))
            ->assertStatus(200)
            ->assertJsonFragment([
                'nim'        => '202401001',
                'nama_prodi' => 'Teknik Informatika',
            ]);

        // Soft delete
        $this->get(route('mahasiswa.delete', $mhs->id))
            ->assertRedirect(route('mahasiswa.index'));
        $this->assertSoftDeleted('mahasiswa', ['id' => $mhs->id]);

        // Trash view shows soft-deleted student
        $this->get(route('mahasiswa.trash'))
            ->assertStatus(200)
            ->assertSee('Ahmad Fauzi');

        // Restore
        $this->get(route('mahasiswa.restore', $mhs->id))
            ->assertRedirect(route('mahasiswa.index'));
        $this->assertNotSoftDeleted('mahasiswa', ['id' => $mhs->id]);

        // Soft delete again then force delete
        $this->get(route('mahasiswa.delete', $mhs->id));
        $this->get(route('mahasiswa.forceDelete', $mhs->id))
            ->assertRedirect(route('mahasiswa.trash'));
        $this->assertDatabaseMissing('mahasiswa', ['id' => $mhs->id]);
    }

    public function test_statistics_page_shows_gender_percentages(): void
    {
        $this->seed(ProdiSeeder::class);
        $this->seed(MahasiswaSeeder::class);

        $response = $this->get(route('mahasiswa.statistics'));

        $response->assertStatus(200);
        $response->assertSee('Diagram Batang');
        $response->assertSee('50,0%');
        $response->assertSee('Laki-laki');
        $response->assertSee('Perempuan');
    }
}
