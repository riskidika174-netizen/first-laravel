<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;
class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'nim'           => '202401001',
                'nama'          => 'Ahmad Fauzi',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2004-03-15',
                'alamat'        => 'Jl. HR. Soebrantas No. 12, Pekanbaru',
                'email'         => 'ahmad.fauzi@kampus.ac.id',
                'no_hp'         => '081234567801',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nim'           => '202401002',
                'nama'          => 'Siti Rahmawati',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2004-07-22',
                'alamat'        => 'Jl. Sudirman No. 45, Pekanbaru',
                'email'         => 'siti.rahma@kampus.ac.id',
                'no_hp'         => '081234567802',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);

    }
}
