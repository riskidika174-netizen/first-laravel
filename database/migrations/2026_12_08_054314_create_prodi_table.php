<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Migration Tabel Induk: create_prodi_table.php
        Schema::create('prodi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kode_prodi', 10)->unique();
            $table->string('nama_prodi', 100);
            $table->timestamps();
        });
// 2. Migration Tambah FK: add_prodi_id_to_mahasiswa_table.php
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->unsignedBigInteger('prodi_id')
                ->nullable()
                ->after('id');
            $table->foreign('prodi_id')
                ->references('id')
                ->on('prodi')
                ->onDelete('set null');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prodi');
    }
};
