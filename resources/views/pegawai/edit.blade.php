
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pegawai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 20%, rgba(59,130,246,0.7), transparent 40%),
                radial-gradient(circle at 90% 10%, rgba(168,85,247,0.6), transparent 40%),
                radial-gradient(circle at 50% 100%, rgba(6,182,212,0.5), transparent 45%),
                linear-gradient(135deg, #0f172a, #172554, #312e81);
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            color: white;
        }

        /* CONTAINER */
        .container {
            max-width: 850px;
        }

        /* HEADER */
        .header {
            background: rgba(255,255,255,0.10);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 18px;
            padding: 20px 25px;
            margin-top: 35px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .header h3 {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header p {
            color: rgba(255,255,255,0.65);
            margin: 0;
        }

        /* CARD */
        .edit-card {
            background: rgba(255,255,255,0.10);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            animation: fadeIn 0.8s ease;
        }

        .form-title {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-description {
            color: rgba(255,255,255,0.6);
            margin-bottom: 30px;
        }

        /* FORM */
        .form-label {
            color: white;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-control {
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 10px;
            padding: 13px;
            color: white;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.18);
            border-color: #60a5fa;
            color: white;
            box-shadow: 0 0 12px rgba(59,130,246,0.3);
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.45);
        }

        textarea.form-control {
            resize: none;
        }

        /* BUTTON */
        .btn-save {
            background: linear-gradient(135deg, #2563eb, #6366f1);
            border: none;
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, #1d4ed8, #4f46e5);
            color: white;
            transform: translateY(-3px);
        }

        .btn-back {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.25);
            color: white;
            transform: translateY(-3px);
        }

        /* FOOTER */
        footer {
            text-align: center;
            margin-top: 25px;
            padding-bottom: 25px;
            color: rgba(255,255,255,0.5);
        }

        /* ANIMATION */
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
        @media (max-width: 576px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .edit-card {
                padding: 22px;
            }

            .button-group {
                flex-direction: column;
            }

            .button-group .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h3>
                <i class="bi bi-people-fill me-2"></i>
                Edit Data Pegawai
            </h3>

            <p>Sistem Informasi Data Pegawai</p>
        </div>

        <div class="text-end">
            <h6 class="mb-1">
                <i class="bi bi-person-circle"></i>
                RIZKY DIKA F
            </h6>

            <small class="text-white-50">
                Administrator
            </small>
        </div>
    </div>

    <!-- FORM EDIT -->
    <div class="edit-card">

        <div class="form-title">
            <i class="bi bi-pencil-square text-info me-2"></i>
            Formulir Edit Pegawai
        </div>

        <p class="form-description">
            Silakan perbarui informasi data pegawai di bawah ini.
        </p>

        <form action="{{ route('pegawai.update', $pegawai->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <!-- NAMA -->
            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-person me-2"></i>
                    Nama Pegawai
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan nama pegawai"
                       value="{{ old('nama', $pegawai->nama) }}"
                       required>
            </div>

            <!-- EMAIL -->
            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-envelope me-2"></i>
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Masukkan email pegawai"
                       value="{{ old('email', $pegawai->email) }}">
            </div>

            <!-- ALAMAT -->
            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-geo-alt me-2"></i>
                    Alamat
                </label>

                <textarea name="alamat"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan alamat pegawai">{{ old('alamat', $pegawai->alamat) }}</textarea>
            </div>

            <hr class="border-light opacity-25 mb-4">

            <!-- BUTTON -->
            <div class="d-flex gap-3 button-group">

                <button type="submit" class="btn btn-save">
                    <i class="bi bi-save me-2"></i>
                    Simpan Perubahan
                </button>

                <a href="{{ route('pegawai.index') }}"
                   class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </a>

            </div>

        </form>

    </div>

    <!-- FOOTER -->
    <footer>
        <small>
            &copy; {{ date('Y') }} RIZKY DIKA |
            Sistem Informasi Pegawai
        </small>
    </footer>

</div>

</body>
</html>
