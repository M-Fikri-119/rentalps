<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Unit PS</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url("{{ asset('images/rental.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .overlay {
            min-height: 100vh;
            background: rgba(15, 23, 42, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .glass-card {
            width: 100%;
            max-width: 520px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.35);
            color: #f8fafc;
        }

        .glass-header {
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        label {
            font-weight: 500;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            background: rgba(255,255,255,0.85);
        }

        .btn-elegant {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            border-radius: 30px;
            padding: 10px 22px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-elegant:hover {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            transform: scale(1.05);
        }

        .btn-back {
            border-radius: 30px;
            padding: 10px 22px;
        }
    </style>
</head>
<body>

<div class="overlay">
    <div class="glass-card">

        <div class="card-header glass-header text-center py-3">
            <h5 class="mb-0 fw-semibold">Tambah Unit PlayStation</h5>
        </div>

        <div class="card-body px-4 py-4">
            <form action="{{ route('units.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Unit</label>
                    <input type="text" name="nama_unit" class="form-control" placeholder="Contoh: PS 1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipe PS</label>
                    <input type="text" name="tipe_ps" class="form-control" placeholder="PS4 / PS5" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga per Jam</label>
                    <input type="number" name="harga_per_jam" class="form-control" placeholder="Contoh: 12000" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="tersedia">Tersedia</option>
                        <option value="dipakai">Dipakai</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('units.index') }}" class="btn btn-secondary btn-back">
                        ← Kembali
                    </a>
                    <button type="submit" class="btn btn-elegant">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="card-footer text-center bg-transparent border-0 pb-3">
            <a href="{{ route('dashboard') }}" class="text-decoration-none text-light opacity-75">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
