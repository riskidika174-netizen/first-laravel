<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: radial-gradient(circle at 10% 20%, rgba(59,130,246,.7), transparent 40%), radial-gradient(circle at 90% 10%, rgba(168,85,247,.6), transparent 40%), radial-gradient(circle at 50% 100%, rgba(6,182,212,.5), transparent 45%), linear-gradient(135deg, #0f172a, #172554, #312e81);
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            color: white;
        }
        .sidebar { width: 250px; min-height: 100vh; position: fixed; inset: 0 auto 0 0; padding: 25px 15px; background: rgba(255,255,255,.08); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px); border-right: 1px solid rgba(255,255,255,.2); box-shadow: 5px 0 25px rgba(0,0,0,.1); }
        .brand { font-size: 22px; font-weight: bold; text-align: center; padding: 15px 5px 30px; }
        .sidebar a { display: block; text-decoration: none; color: rgba(255,255,255,.8); padding: 13px 15px; margin-bottom: 10px; border-radius: 12px; transition: .3s; }
        .sidebar a i { margin-right: 10px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,.2); color: white; transform: translateX(5px); border: 1px solid rgba(255,255,255,.15); }
        .theme-toggle { position: absolute; left: 15px; right: 15px; bottom: 20px; display: flex; gap: 6px; padding: 5px; border-radius: 12px; background: rgba(0,0,0,.18); }
        .theme-toggle button { flex: 1; border: 0; border-radius: 8px; padding: 8px 4px; color: rgba(255,255,255,.75); background: transparent; font-size: 12px; }
        .theme-toggle button.active { color: #172554; background: #fff; }
        body.light-mode { background: #eef4ff; color: #172554; }
        body.light-mode .sidebar { background: rgba(255,255,255,.78); border-right-color: rgba(30,64,175,.15); }
        body.light-mode .sidebar a { color: #334155; } body.light-mode .sidebar a:hover, body.light-mode .sidebar a.active { color: #172554; background: rgba(59,130,246,.16); }
        body.light-mode .glass { background: rgba(255,255,255,.72); border-color: rgba(30,64,175,.16); box-shadow: 0 8px 32px rgba(30,64,175,.12); }
        body.light-mode .table tbody td { background: rgba(255,255,255,.55); color: #172554; } body.light-mode .text-white-50, body.light-mode footer { color: #64748b !important; }
        .main-content { margin-left: 250px; padding: 30px; }
        .glass { background: rgba(255,255,255,.1); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,.25); box-shadow: 0 8px 32px rgba(0,0,0,.2), inset 0 1px 1px rgba(255,255,255,.15); border-radius: 20px; }
        .topbar { padding: 20px 25px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; gap: 15px; }
        .stat-card { padding: 22px; transition: .4s; height: 100%; }
        .stat-card:hover { transform: translateY(-7px); background: rgba(255,255,255,.18); box-shadow: 0 15px 35px rgba(0,0,0,.3); }
        .stat-icon { font-size: 32px; margin-bottom: 15px; }
        .stat-card h2 { font-size: 35px; font-weight: bold; }
        .stat-card p { color: rgba(255,255,255,.8); margin: 0; }
        .table { color: white; border-color: rgba(255,255,255,.2); margin-bottom: 0; }
        .table thead th { background: rgba(59,130,246,.3); color: white; padding: 15px; white-space: nowrap; }
        .table tbody td { background: rgba(255,255,255,.05); color: white; padding: 13px; }
        .table tbody tr:hover td { background: rgba(255,255,255,.15); }
        .btn-glass { background: rgba(255,255,255,.15); color: white; border: 1px solid rgba(255,255,255,.3); padding: 10px 20px; border-radius: 10px; transition: .3s; }
        .btn-glass:hover { background: rgba(255,255,255,.3); color: white; transform: translateY(-4px); }
        .form-control, .form-select { background: rgba(255,255,255,.92); }
        footer { color: rgba(255,255,255,.6); }
        .fade-in { animation: fadeIn 1s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 768px) { .sidebar { position: relative; width: 100%; min-height: auto; } .sidebar nav { display: flex; flex-wrap: wrap; gap: 5px; } .sidebar a { margin: 0; } .theme-toggle { position: static; margin-top: 15px; } .main-content { margin-left: 0; padding: 15px; } .topbar { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>
@php($isManagement = $isManagement ?? false)
@php($activeMenu = $activeMenu ?? ($isManagement ? 'mahasiswa' : 'dashboard'))
<aside class="sidebar">
    <div class="brand"><i class="bi bi-mortarboard-fill"></i> SISTEM AKADEMIK</div>
    <nav>
        <a href="{{ route('dashboard') }}" class="{{ $activeMenu === 'dashboard' ? 'active' : '' }}"><i class="bi bi-activity"></i> Dashboard</a>
        <a href="{{ route('mahasiswa.index') }}" class="{{ $activeMenu === 'mahasiswa' ? 'active' : '' }}"><i class="bi bi-people"></i> Data Mahasiswa</a>
        <a href="{{ route('mahasiswa.statistics') }}" class="{{ $activeMenu === 'statistik' ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Statistik</a>
        <a href="{{ route('mahasiswa.trash') }}" class="{{ $activeMenu === 'trash' ? 'active' : '' }}"><i class="bi bi-trash"></i> Trash</a>
    </nav>
    <div class="theme-toggle" aria-label="Pilih tema"><button type="button" data-theme="dark"><i class="bi bi-moon-stars"></i> Dark</button><button type="button" data-theme="light"><i class="bi bi-sun"></i> Light</button></div>
</aside>

<main class="main-content fade-in">
    <div class="topbar glass" id="dashboard">
        <div>
            <h3 class="fw-bold mb-1">{{ $isManagement ? 'Data Mahasiswa' : 'Dashboard Mahasiswa' }}</h3>
            <p class="mb-0 text-white-50">{{ $isManagement ? 'Kelola seluruh data mahasiswa' : 'Selamat datang di Sistem Informasi Akademik' }}</p>
        </div>
        <div class="text-end">
            <h6 class="mb-1"><i class="bi bi-mortarboard-fill"></i> DATA MAHASISWA</h6>
            <div id="clock"></div>
        </div>
    </div>

    @if (!$isManagement)
    <div class="row g-4 mb-4" id="statistik">
        <div class="col-md-4"><div class="stat-card glass"><div class="stat-icon text-info"><i class="bi bi-people-fill"></i></div><p>Total Mahasiswa</p><h2>{{ $totalMahasiswa }}</h2><small class="text-white-50">Seluruh mahasiswa terdaftar</small></div></div>
        <div class="col-md-4"><div class="stat-card glass"><div class="stat-icon text-primary"><i class="bi bi-gender-male"></i></div><p>Mahasiswa Laki-laki</p><h2>{{ $totalLakiLaki }}</h2><small class="text-white-50">Data mahasiswa berjenis kelamin L</small></div></div>
        <div class="col-md-4"><div class="stat-card glass"><div class="stat-icon text-warning"><i class="bi bi-gender-female"></i></div><p>Mahasiswa Perempuan</p><h2>{{ $totalPerempuan }}</h2><small class="text-white-50">Data mahasiswa berjenis kelamin P</small></div></div>
    </div>
    @endif

    <div class="glass p-4 mb-4" id="mahasiswa">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div><h4 class="fw-bold"><i class="bi bi-table"></i> Data Mahasiswa</h4><p class="text-white-50 mb-0">{{ $isManagement ? 'Kelola seluruh data mahasiswa dan relasi program studi' : 'Ringkasan lima mahasiswa teratas' }}</p></div>
            @if ($isManagement)
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('mahasiswa.json') }}" target="_blank" class="btn btn-glass"><i class="bi bi-code-slash"></i> JSON Relasi</a><a href="{{ route('mahasiswa.create') }}" class="btn btn-glass"><i class="bi bi-plus-circle"></i> Tambah Mahasiswa</a></div>
            @else
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-glass"><i class="bi bi-arrow-right-circle"></i> Kelola Data Mahasiswa</a>
            @endif
        </div>

        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        @if ($isManagement)
        <form method="GET" action="{{ route('mahasiswa.index') }}" class="row g-2 align-items-end mb-4">
            <div class="col-md-5"><label for="keyword" class="form-label">Cari Nama / NIM</label><input id="keyword" name="keyword" value="{{ $keyword ?? '' }}" class="form-control" placeholder="Ketik nama atau NIM..."></div>
            <div class="col-md-4"><label for="prodi_id" class="form-label">Filter Program Studi</label><select id="prodi_id" name="prodi_id" class="form-select"><option value="">-- Semua Program Studi --</option>@foreach ($prodi as $p)<option value="{{ $p->id }}" {{ (string) ($prodi_id ?? '') === (string) $p->id ? 'selected' : '' }}>{{ $p->kode_prodi }} - {{ $p->nama_prodi }}</option>@endforeach</select></div>
            <div class="col-md-3 d-flex gap-2"><button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> Cari / Filter</button>@if (!empty($keyword) || !empty($prodi_id))<a href="{{ route('mahasiswa.index') }}" class="btn btn-light">Reset</a>@endif</div>
        </form>
        @endif

        <div class="table-responsive"><table class="table table-bordered table-hover align-middle"><thead><tr><th>No</th><th>NIM</th><th>Nama Mahasiswa</th><th>Program Studi</th><th>L/P</th><th>Email</th><th>No. HP</th>@if ($isManagement)<th>Aksi</th>@endif</tr></thead><tbody>
            @forelse ($mahasiswa as $index => $m)
                <tr><td>{{ $isManagement ? $mahasiswa->firstItem() + $index : $index + 1 }}</td><td><strong>{{ $m->nim }}</strong></td><td><i class="bi bi-person-circle me-2"></i>{{ $m->nama }}</td><td><i class="bi bi-mortarboard me-2"></i>{{ $m->prodi->nama_prodi ?? 'Belum Dipilih' }}</td><td><span class="badge {{ $m->jenis_kelamin === 'L' ? 'bg-primary' : 'bg-danger' }}">{{ $m->jenis_kelamin }}</span></td><td>{{ $m->email }}</td><td>{{ $m->no_hp }}</td>@if ($isManagement)<td class="text-nowrap"><a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a><a href="{{ route('mahasiswa.delete', $m->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin memindahkan data ini ke Trash?')"><i class="bi bi-trash"></i> Hapus</a></td>@endif</tr>
            @empty
                <tr><td colspan="{{ $isManagement ? 8 : 7 }}" class="text-center">Belum ada data mahasiswa yang sesuai.</td></tr>
            @endforelse
        </tbody></table></div>

        @if ($isManagement)
            <div class="mt-3 d-flex justify-content-end align-items-center flex-wrap gap-2"><div>{{ $mahasiswa->links('vendor.pagination.simple') }}</div></div>
        @else
            <div class="mt-3"><small class="text-white-50">Dashboard menampilkan {{ $mahasiswa->count() }} dari {{ $totalMahasiswa }} mahasiswa. Buka menu Data Mahasiswa untuk pengelolaan lengkap.</small></div>
        @endif
    </div>
    <footer class="text-center mt-4"><small>&copy; {{ date('Y') }} | Sistem Informasi Akademik Mahasiswa</small></footer>
</main>

<script>
    function updateClock() { const now = new Date(); const waktu = now.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', second: '2-digit'}); const tanggal = now.toLocaleDateString('id-ID', {weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'}); document.getElementById('clock').innerHTML = '<i class="bi bi-clock"></i> ' + tanggal + ' | ' + waktu; }
    updateClock();
    setInterval(updateClock, 1000);
    const savedTheme = localStorage.getItem('mahasiswa-theme') || 'dark';
    function setTheme(theme) { document.body.classList.toggle('light-mode', theme === 'light'); document.querySelectorAll('[data-theme]').forEach(button => button.classList.toggle('active', button.dataset.theme === theme)); localStorage.setItem('mahasiswa-theme', theme); }
    document.querySelectorAll('[data-theme]').forEach(button => button.addEventListener('click', () => setTheme(button.dataset.theme)));
    setTheme(savedTheme);
</script>
</body>
</html>
