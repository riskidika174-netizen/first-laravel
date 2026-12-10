<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: radial-gradient(circle at 10% 20%, rgba(59,130,246,.7), transparent 40%), radial-gradient(circle at 90% 10%, rgba(168,85,247,.6), transparent 40%), radial-gradient(circle at 50% 100%, rgba(6,182,212,.5), transparent 45%), linear-gradient(135deg, #0f172a, #172554, #312e81); background-attachment: fixed; font-family: Arial, sans-serif; min-height: 100vh; color: white; }
        .sidebar { width: 250px; min-height: 100vh; position: fixed; inset: 0 auto 0 0; padding: 25px 15px; background: rgba(255,255,255,.08); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px); border-right: 1px solid rgba(255,255,255,.2); box-shadow: 5px 0 25px rgba(0,0,0,.1); }
        .brand { font-size: 22px; font-weight: bold; text-align: center; padding: 15px 5px 30px; }
        .sidebar a { display: block; text-decoration: none; color: rgba(255,255,255,.8); padding: 13px 15px; margin-bottom: 10px; border-radius: 12px; transition: .3s; }
        .sidebar a i { margin-right: 10px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,.2); color: white; transform: translateX(5px); border: 1px solid rgba(255,255,255,.15); }
        .theme-toggle { position: absolute; left: 15px; right: 15px; bottom: 20px; display: flex; gap: 6px; padding: 5px; border-radius: 12px; background: rgba(0,0,0,.18); } .theme-toggle button { flex: 1; border: 0; border-radius: 8px; padding: 8px 4px; color: rgba(255,255,255,.75); background: transparent; font-size: 12px; } .theme-toggle button.active { color: #172554; background: #fff; } body.light-mode { background: #eef4ff; color: #172554; } body.light-mode .sidebar { background: rgba(255,255,255,.78); border-right-color: rgba(30,64,175,.15); } body.light-mode .sidebar a { color: #334155; } body.light-mode .sidebar a:hover, body.light-mode .sidebar a.active { color: #172554; background: rgba(59,130,246,.16); } body.light-mode .glass { background: rgba(255,255,255,.72); border-color: rgba(30,64,175,.16); } body.light-mode .text-white-50, body.light-mode footer { color: #64748b !important; }
        .main-content { margin-left: 250px; padding: 30px; }
        .glass { background: rgba(255,255,255,.1); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,.25); box-shadow: 0 8px 32px rgba(0,0,0,.2), inset 0 1px 1px rgba(255,255,255,.15); border-radius: 20px; }
        .topbar { padding: 20px 25px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; gap: 15px; }
        .form-control, .form-select { background: rgba(255,255,255,.94); border: 0; padding: 12px 14px; }
        .form-label { color: rgba(255,255,255,.9); font-weight: 600; }
        .btn-glass { background: rgba(255,255,255,.15); color: white; border: 1px solid rgba(255,255,255,.3); padding: 10px 20px; border-radius: 10px; transition: .3s; }
        .btn-glass:hover { background: rgba(255,255,255,.3); color: white; transform: translateY(-4px); }
        footer { color: rgba(255,255,255,.6); }
        @media (max-width: 768px) { .sidebar { position: relative; width: 100%; min-height: auto; } .sidebar nav { display: flex; flex-wrap: wrap; gap: 5px; } .sidebar a { margin: 0; } .theme-toggle { position: static; margin-top: 15px; } .main-content { margin-left: 0; padding: 15px; } .topbar { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand"><i class="bi bi-mortarboard-fill"></i> SISTEM AKADEMIK</div>
    <nav>
        <a href="{{ route('dashboard') }}"><i class="bi bi-activity"></i> Dashboard</a>
        <a href="{{ route('mahasiswa.index') }}" class="active"><i class="bi bi-people"></i> Data Mahasiswa</a>
        <a href="{{ route('mahasiswa.statistics') }}"><i class="bi bi-bar-chart"></i> Statistik</a>
        <a href="{{ route('mahasiswa.trash') }}"><i class="bi bi-trash"></i> Trash</a>
    </nav>
    <div class="theme-toggle" aria-label="Pilih tema"><button type="button" data-theme="dark"><i class="bi bi-moon-stars"></i> Dark</button><button type="button" data-theme="light"><i class="bi bi-sun"></i> Light</button></div>
</aside>

<main class="main-content">
    <div class="topbar glass">
        <div><h3 class="fw-bold mb-1">Tambah Mahasiswa</h3><p class="mb-0 text-white-50">Tambahkan data mahasiswa baru ke sistem akademik</p></div>
        <div class="text-end"><h6 class="mb-1"><i class="bi bi-mortarboard-fill"></i> DATA MAHASISWA</h6><div id="clock"></div></div>
    </div>

    <div class="glass p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div><h4 class="fw-bold mb-1"><i class="bi bi-person-plus"></i> Form Mahasiswa</h4><p class="text-white-50 mb-0">Lengkapi seluruh informasi yang diperlukan.</p></div>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-glass"><i class="bi bi-arrow-left"></i> Kembali ke Data Mahasiswa</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('mahasiswa.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label for="prodi_id" class="form-label">Program Studi</label><select id="prodi_id" name="prodi_id" class="form-select"><option value="">-- Pilih Program Studi --</option>@foreach ($prodi as $p)<option value="{{ $p->id }}" {{ old('prodi_id') == $p->id ? 'selected' : '' }}>{{ $p->kode_prodi }} - {{ $p->nama_prodi }}</option>@endforeach</select></div>
                <div class="col-md-6"><label for="nim" class="form-label">NIM <span class="text-warning">*</span></label><input id="nim" name="nim" value="{{ old('nim') }}" class="form-control" maxlength="15" required></div>
                <div class="col-md-6"><label for="nama" class="form-label">Nama Lengkap <span class="text-warning">*</span></label><input id="nama" name="nama" value="{{ old('nama') }}" class="form-control" maxlength="100" required></div>
                <div class="col-md-3"><label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-warning">*</span></label><select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required><option value="">-- Pilih --</option><option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>L - Laki-laki</option><option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>P - Perempuan</option></select></div>
                <div class="col-md-3"><label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-warning">*</span></label><input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control" required></div>
                <div class="col-md-6"><label for="email" class="form-label">Email <span class="text-warning">*</span></label><input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                <div class="col-md-6"><label for="no_hp" class="form-label">No. HP <span class="text-warning">*</span></label><input id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control" maxlength="15" required></div>
                <div class="col-12"><label for="alamat" class="form-label">Alamat <span class="text-warning">*</span></label><textarea id="alamat" name="alamat" rows="4" class="form-control" required>{{ old('alamat') }}</textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Data</button><a href="{{ route('mahasiswa.index') }}" class="btn btn-glass">Batal</a></div>
        </form>
    </div>
    <footer class="text-center mt-4"><small>&copy; {{ date('Y') }} | Sistem Informasi Akademik Mahasiswa</small></footer>
</main>
<script>
    function updateClock() { const now = new Date(); const waktu = now.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', second: '2-digit'}); const tanggal = now.toLocaleDateString('id-ID', {weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'}); document.getElementById('clock').innerHTML = '<i class="bi bi-clock"></i> ' + tanggal + ' | ' + waktu; }
    updateClock(); setInterval(updateClock, 1000);
    const savedTheme = localStorage.getItem('mahasiswa-theme') || 'dark';
    function setTheme(theme) { document.body.classList.toggle('light-mode', theme === 'light'); document.querySelectorAll('[data-theme]').forEach(button => button.classList.toggle('active', button.dataset.theme === theme)); localStorage.setItem('mahasiswa-theme', theme); }
    document.querySelectorAll('[data-theme]').forEach(button => button.addEventListener('click', () => setTheme(button.dataset.theme)));
    setTheme(savedTheme);
</script>
</body>
</html>
