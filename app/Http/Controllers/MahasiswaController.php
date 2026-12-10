<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // --- Contoh query Eloquent yang sudah ada ---
        // 1. Mengambil seluruh baris data (Collection)
        $semua_mahasiswa = Mahasiswa::all();
        // 2. Mencari 1 baris berdasarkan Primary Key id = 1
        $mahasiswa_by_id = Mahasiswa::find(1);
        // 3. Mencari data atau melempar HTTP 404 jika kosong
        $mahasiswa_or_fail = Mahasiswa::findOrFail(1);
        // 4. Mengambil baris pertama jenis_kelamin = 'L'
        $mhs_laki = Mahasiswa::where("jenis_kelamin", "L")->first();
        // 5. Pencarian kata kunci dengan operator LIKE
        $hasil_cari = Mahasiswa::where("nama", "LIKE", "%Ahmad%")->get();
        // 6. Fungsi Agregasi (count, max, min)
        $jumlah_total      = Mahasiswa::count();
        $jumlah_perempuan  = Mahasiswa::where("jenis_kelamin", "P")->count();
        $tgl_lahir_termuda = Mahasiswa::max("tanggal_lahir");
        $tgl_lahir_tertua  = Mahasiswa::min("tanggal_lahir");

        // --- Query utama untuk halaman daftar mahasiswa ---
        $mahasiswa = Mahasiswa::with('prodi')->paginate(5);

        return view('mahasiswa.list', compact('mahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prodi = Prodi::all();

        return view('mahasiswa.create', compact('prodi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "prodi_id"      => "nullable|exists:prodi,id",
            "nim"           => "required|max:15|unique:mahasiswa,nim",
            "nama"          => "required|max:100",
            "jenis_kelamin" => "required|in:L,P",
            "tanggal_lahir" => "required|date",
            "alamat"        => "required",
            "email"         => "required|email",
            "no_hp"         => "required|max:15",
        ]);

        Mahasiswa::create($validated);

        return redirect()->route("mahasiswa.index")
            ->with("status", "Data mahasiswa berhasil ditambahkan!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 3. Perbarui data dengan findOrFail() & save()
        $mhs         = Mahasiswa::findOrFail($id);
        $mhs->alamat = $request->input('alamat', 'Jl. Melati Indah No. 5');
        $mhs->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Soft delete data mahasiswa.
     */
    public function delete(string $id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $mhs->delete();
    }

    /**
     * Menampilkan data mahasiswa yang terhapus (Soft Delete).
     */
    public function trash()
    {
        $terhapus = Mahasiswa::onlyTrashed()->get();
        return response()->json($terhapus);
    }

    /**
     * Mengembalikan data mahasiswa dari trash.
     */
    public function restore(string $id)
    {
        $mhs = Mahasiswa::onlyTrashed()->findOrFail($id);
        $mhs->restore();
    }

    /**
     * Menghapus permanen data mahasiswa dari database.
     */
    public function forceDelete(string $id)
    {
        $mhs = Mahasiswa::onlyTrashed()->findOrFail($id);
        $mhs->forceDelete();
    }
}
