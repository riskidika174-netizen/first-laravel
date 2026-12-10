
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Pegawai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        /* BACKGROUND GLASSMORPHISM */
        body {
            margin: 0;
            background:
                radial-gradient(circle at 10% 20%, rgba(59,130,246,0.7), transparent 40%),
                radial-gradient(circle at 90% 10%, rgba(168,85,247,0.6), transparent 40%),
                radial-gradient(circle at 50% 100%, rgba(6,182,212,0.5), transparent 45%),
                linear-gradient(135deg, #0f172a, #172554, #312e81);

            background-attachment: fixed;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            color: white;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;

            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);

            border-right: 1px solid rgba(255,255,255,0.2);
            box-shadow: 5px 0 25px rgba(0,0,0,0.1);
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            padding: 15px 5px 30px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: rgba(255,255,255,0.8);
            padding: 13px 15px;
            margin-bottom: 10px;
            border-radius: 12px;
            transition: 0.3s;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
            border: 1px solid rgba(255,255,255,0.15);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        /* GLASSMORPHISM */
        .glass {
            background: rgba(255,255,255,0.10);

            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);

            border: 1px solid rgba(255,255,255,0.25);

            box-shadow:
                0 8px 32px rgba(0,0,0,0.2),
                inset 0 1px 1px rgba(255,255,255,0.15);

            border-radius: 20px;
        }

        /* HEADER */
        .topbar {
            padding: 20px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        /* STATISTIK */
        .stat-card {
            padding: 22px;
            transition: 0.4s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-7px);
            background: rgba(255,255,255,0.18);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .stat-card h2 {
            font-size: 35px;
            font-weight: bold;
        }

        .stat-card p {
            color: rgba(255,255,255,0.8);
            margin: 0;
        }

        /* TABEL */
        .table {
            color: white;
            border-color: rgba(255,255,255,0.2);
            margin-bottom: 0;
        }

        .table thead th {
            background: rgba(59,130,246,0.3);
            color: white;
            padding: 15px;
            white-space: nowrap;
        }

        .table tbody td {
            background: rgba(255,255,255,0.05);
            color: white;
            padding: 13px;
        }

        .table tbody tr:hover td {
            background: rgba(255,255,255,0.15);
        }

        /* BUTTON */
        .btn-glass {
            background: rgba(255,255,255,0.15);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 20px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-glass:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            transform: translateY(-4px);
        }

        /* JAM DIGITAL */
        #clock {
            font-size: 14px;
            color: rgba(255,255,255,0.8);
        }

        footer {
            color: rgba(255,255,255,0.6);
        }

        /* ANIMASI */
        .fade-in {
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .sidebar a {
                margin: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-terminal-fill"></i> RIZKY DIKA F
    </div>

    <nav>
        <a href="#dashboard" class="active">
            <i class="bi bi-activity"></i> Dashboard
        </a>

        <a href="#pegawai">
            <i class="bi bi-people"></i> Data Pegawai
        </a>

        <a href="#statistik">
            <i class="bi bi-bar-chart"></i> Statistik
        </a>
    </nav>

</aside>


<!-- MAIN CONTENT -->
<main class="main-content fade-in">

    <!-- HEADER -->
    <div class="topbar glass" id="dashboard">

        <div>
            <h3 class="fw-bold mb-1">Dashboard</h3>

            <p class="mb-0 text-white-50">
                Selamat datang di Sistem Informasi Pegawai
            </p>
        </div>

        <div class="text-end">

            <h6 class="mb-1">
                <i class="bi bi-person-circle"></i> RIZKY DIKA F
            </h6>

            <div id="clock"></div>

        </div>

    </div>


    <!-- STATISTIK -->
    <div class="row g-4 mb-4" id="statistik">

        <!-- TOTAL PEGAWAI -->
        <div class="col-md-4">

            <div class="stat-card glass">

                <div class="stat-icon text-info">
                    <i class="bi bi-people-fill"></i>
                </div>

                <p>Total Pegawai</p>

                <h2>{{ $pegawai->count() }}</h2>

                <small class="text-white-50">
                    Seluruh pegawai terdaftar
                </small>

            </div>

        </div>


        <!-- DATA EMAIL -->
        <div class="col-md-4">

            <div class="stat-card glass">

                <div class="stat-icon text-warning">
                    <i class="bi bi-envelope-fill"></i>
                </div>

                <p>Data Email</p>

                <h2>
                    {{ $pegawai->whereNotNull('email')->where('email', '!=', '')->count() }}
                </h2>

                <small class="text-white-50">
                    Pegawai dengan email terisi
                </small>

            </div>

        </div>


        <!-- DATA ALAMAT -->
        <div class="col-md-4">

            <div class="stat-card glass">

                <div class="stat-icon text-success">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <p>Data Alamat</p>

                <h2>
                    {{ $pegawai->whereNotNull('alamat')->where('alamat', '!=', '')->count() }}
                </h2>

                <small class="text-white-50">
                    Pegawai dengan alamat terisi
                </small>

            </div>

        </div>

    </div>


    <!-- DATA PEGAWAI -->
    <div class="glass p-4 mb-4" id="pegawai">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <div>

                <h4 class="fw-bold">
                    <i class="bi bi-table"></i> Data Pegawai
                </h4>

                <p class="text-white-50 mb-0">
                    Informasi seluruh pegawai
                </p>

            </div>

            <button class="btn btn-glass"
                onclick="alert('Silakan tambahkan fitur form pegawai')">

                <i class="bi bi-plus-circle"></i>
                Tambah Pegawai

            </button>

        </div>


        <!-- TABEL PEGAWAI -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th width="7%">No</th>
                        <th>Nama Pegawai</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pegawai as $p)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <i class="bi bi-person-circle me-2"></i>
                                {{ $p->nama }}
                            </td>

                            <td>
                                <i class="bi bi-envelope me-2"></i>
                                {{ $p->email ?? '-' }}
                            </td>

                            <td>
                                <i class="bi bi-geo-alt me-2"></i>
                                {{ $p->alamat ?? '-' }}
                            </td>
                        <td class="text-center">

                        <!-- TOMBOL EDIT -->
                        <a href="{{ route('pegawai.edit', $p->id) }}"
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </a>

                        <!-- TOMBOL HAPUS -->
                        <form action="{{ route('pegawai.destroy', $p->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data pegawai ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                                Hapus
                            </button>

                        </form>

                    </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada data pegawai.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- FOOTER -->
    <footer class="text-center mt-4">

        <small>
            &copy; {{ date('Y') }} RIZKY DIKA | Sistem Informasi Pegawai
        </small>

    </footer>

</main>


<!-- JAVASCRIPT JAM DIGITAL -->
<script>

    function updateClock() {

        const now = new Date();

        const waktu = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        const tanggal = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

        document.getElementById('clock').innerHTML =
            '<i class="bi bi-clock"></i> ' + tanggal + ' | ' + waktu;

    }

    updateClock();

    setInterval(updateClock, 1000);

</script>

</body>
</html>
