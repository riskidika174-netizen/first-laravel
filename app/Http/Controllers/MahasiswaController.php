<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display the dashboard summary with only five students.
     */
    public function dashboard()
    {
        $mahasiswa = Mahasiswa::with('prodi')
            ->latest('id')
            ->limit(5)
            ->get();
        $prodi = Prodi::orderBy('id', 'asc')->get();
        $trashCount = Mahasiswa::onlyTrashed()->count();
        $totalMahasiswa = Mahasiswa::count();
        $totalLakiLaki = Mahasiswa::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Mahasiswa::where('jenis_kelamin', 'P')->count();

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'prodi',
            'trashCount',
            'totalMahasiswa',
            'totalLakiLaki',
            'totalPerempuan'
        ));
    }

    /**
     * Display gender statistics for active students.
     */
    public function statistics()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalLakiLaki = Mahasiswa::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Mahasiswa::where('jenis_kelamin', 'P')->count();

        return view('mahasiswa.statistics', [
            'totalMahasiswa' => $totalMahasiswa,
            'totalLakiLaki' => $totalLakiLaki,
            'totalPerempuan' => $totalPerempuan,
            'persentaseLakiLaki' => $totalMahasiswa > 0 ? round(($totalLakiLaki / $totalMahasiswa) * 100, 1) : 0,
            'persentasePerempuan' => $totalMahasiswa > 0 ? round(($totalPerempuan / $totalMahasiswa) * 100, 1) : 0,
            'trashCount' => Mahasiswa::onlyTrashed()->count(),
        ]);
    }

    /**
     * Display a listing of the resource with search & prodi filter.
     */
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        $prodi_id = $request->get('prodi_id');

        $query = Mahasiswa::with('prodi');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'LIKE', "%{$keyword}%")
                    ->orWhere('nim', 'LIKE', "%{$keyword}%");
            });
        }

        if (!empty($prodi_id)) {
            $query->where('prodi_id', $prodi_id);
        }

        $mahasiswa = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();
        $prodi = Prodi::orderBy('id', 'asc')->get();
        $trashCount = Mahasiswa::onlyTrashed()->count();
        $totalMahasiswa = Mahasiswa::count();
        $totalLakiLaki = Mahasiswa::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Mahasiswa::where('jenis_kelamin', 'P')->count();

        return view('mahasiswa.list', compact(
            'mahasiswa',
            'prodi',
            'keyword',
            'prodi_id',
            'trashCount',
            'totalMahasiswa',
            'totalLakiLaki',
            'totalPerempuan'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prodi = Prodi::orderBy('id', 'asc')->get();

        return view('mahasiswa.create', compact('prodi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'prodi_id'      => 'nullable|exists:prodi,id',
            'nim'           => 'required|max:15|unique:mahasiswa,nim',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'email'         => 'required|email',
            'no_hp'         => 'required|max:15',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('status', 'Data mahasiswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource as JSON with prodi relation.
     */
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::with('prodi')->findOrFail($id);

        return response()->json($mahasiswa);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $prodi = Prodi::orderBy('id', 'asc')->get();

        return view('mahasiswa.edit', compact('mahasiswa', 'prodi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mhs = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'prodi_id'      => 'nullable|exists:prodi,id',
            'nim'           => "required|max:15|unique:mahasiswa,nim,{$id}",
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'email'         => 'required|email',
            'no_hp'         => 'required|max:15',
        ]);

        $mhs->update($validated);

        return redirect()->route('mahasiswa.index')
            ->with('status', "Data {$mhs->nama} berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->delete($id);
    }

    /**
     * Soft delete data mahasiswa.
     */
    public function delete(string $id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $mhs->delete();

        return redirect()->route('mahasiswa.index')
            ->with('status', "Data {$mhs->nama} dipindahkan ke Trash.");
    }

    /**
     * Menampilkan data mahasiswa yang terhapus (Soft Delete).
     */
    public function trash()
    {
        $mahasiswa = Mahasiswa::with('prodi')
            ->onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('mahasiswa.trash', compact('mahasiswa'));
    }

    /**
     * Mengembalikan data mahasiswa dari trash.
     */
    public function restore(string $id)
    {
        $mhs = Mahasiswa::withTrashed()->findOrFail($id);
        $mhs->restore();

        return redirect()->route('mahasiswa.index')
            ->with('status', "Data {$mhs->nama} berhasil dipulihkan!");
    }

    /**
     * Menghapus permanen data mahasiswa dari database.
     */
    public function forceDelete(string $id)
    {
        $mhs = Mahasiswa::onlyTrashed()->findOrFail($id);
        $mhs->forceDelete();

        return redirect()->route('mahasiswa.trash')
            ->with('status', 'Data dihapus permanen.');
    }

    /**
     * Representasi JSON seluruh mahasiswa beserta relasi prodi.
     */
    public function json()
    {
        $mahasiswa = Mahasiswa::with('prodi')->orderBy('id', 'asc')->get();

        return response()->json($mahasiswa);
    }
}
