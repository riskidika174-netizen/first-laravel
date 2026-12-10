<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = Prodi::pluck('id', 'kode_prodi');

        $students = [
            ['TI', '202401001', 'Ahmad Fauzi', 'L', '2004-03-15', 'Jl. HR. Soebrantas No. 12, Pekanbaru', 'ahmad.fauzi@kampus.ac.id', '081234567801'],
            ['SI', '202401002', 'Siti Rahmawati', 'P', '2004-07-22', 'Jl. Sudirman No. 45, Pekanbaru', 'siti.rahma@kampus.ac.id', '081234567802'],
            ['MI', '202401003', 'Rizky Pratama', 'L', '2003-11-08', 'Jl. Tuanku Tambusai No. 88, Pekanbaru', 'rizky.pratama@kampus.ac.id', '081234567803'],
            ['TI', '202401004', 'Dinda Maharani', 'P', '2004-01-19', 'Jl. Garuda Sakti No. 21, Pekanbaru', 'dinda.maharani@kampus.ac.id', '081234567804'],
            ['SI', '202401005', 'Fajar Ramadhan', 'L', '2003-12-02', 'Jl. Nangka No. 17, Pekanbaru', 'fajar.ramadhan@kampus.ac.id', '081234567805'],
            ['MI', '202401006', 'Ayu Lestari', 'P', '2004-05-27', 'Jl. Cipta Karya No. 9, Pekanbaru', 'ayu.lestari@kampus.ac.id', '081234567806'],
            ['TI', '202401007', 'Bagas Saputra', 'L', '2004-08-11', 'Jl. Delima No. 31, Pekanbaru', 'bagas.saputra@kampus.ac.id', '081234567807'],
            ['SI', '202401008', 'Nabila Putri', 'P', '2003-10-14', 'Jl. Melur No. 6, Pekanbaru', 'nabila.putri@kampus.ac.id', '081234567808'],
            ['MI', '202401009', 'Hendra Wijaya', 'L', '2004-02-25', 'Jl. Paus No. 44, Pekanbaru', 'hendra.wijaya@kampus.ac.id', '081234567809'],
            ['TI', '202401010', 'Melati Sari', 'P', '2004-06-03', 'Jl. Kaharuddin Nasution No. 12, Pekanbaru', 'melati.sari@kampus.ac.id', '081234567810'],
            ['SI', '202401011', 'Ilham Maulana', 'L', '2003-09-18', 'Jl. Arifin Ahmad No. 20, Pekanbaru', 'ilham.maulana@kampus.ac.id', '081234567811'],
            ['MI', '202401012', 'Putri Amelia', 'P', '2004-04-30', 'Jl. Soekarno Hatta No. 55, Pekanbaru', 'putri.amelia@kampus.ac.id', '081234567812'],
        ];

        $rows = array_map(
            fn (array $student): array => [
                'prodi_id' => $prodi[$student[0]] ?? null,
                'nim' => $student[1],
                'nama' => $student[2],
                'jenis_kelamin' => $student[3],
                'tanggal_lahir' => $student[4],
                'alamat' => $student[5],
                'email' => $student[6],
                'no_hp' => $student[7],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            $students
        );

        DB::table('mahasiswa')->upsert(
            $rows,
            ['nim'],
            ['prodi_id', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'email', 'no_hp', 'updated_at']
        );
    }
}
