<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Peminjaman | Rental PS</title>

    {{-- Bootstrap 5.3.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: 
                linear-gradient(rgba(10,15,30,.75), rgba(10,15,30,.75)),
                url('https://images.unsplash.com/photo-1606813909027-15c05b4b8d8e') center/cover no-repeat;
        }

        .glass-card {
            backdrop-filter: blur(14px);
            background: rgba(255,255,255,.12);
            border-radius: 18px;
            box-shadow: 0 25px 50px rgba(0,0,0,.4);
            color: #fff;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: none;
            background: rgba(255,255,255,.9);
        }

        .btn-primary {
            border-radius: 30px;
            padding: 10px 30px;
        }

        .btn-secondary {
            border-radius: 30px;
        }

        label {
            font-weight: 500;
            margin-bottom: 6px;
        }
    </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="glass-card p-5 col-lg-5 col-md-7 col-12">

        <h3 class="text-center mb-4 fw-semibold">
            Tambah Peminjaman PlayStation
        </h3>

        <form action="{{ route('rentals.store') }}" method="POST">
            @csrf

            {{-- Nama Peminjam --}}
            <div class="mb-3">
                <label>Nama Peminjam</label>
                <input type="text" name="nama_peminjam"
                       class="form-control"
                       placeholder="Contoh: Andi"
                       required>
            </div>

            {{-- Pilih Unit --}}
            <div class="mb-3">
                <label>Unit PlayStation</label>
                <select name="unit_id" class="form-select" required>
                    <option value="">-- Pilih Unit --</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}">
                            {{ $unit->nama_unit }} ({{ $unit->tipe_ps }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Durasi --}}
            <div class="mb-4">
                <label>Durasi Sewa (Jam)</label>
                <input type="number" name="lama_sewa"
                       class="form-control"
                       min="1"
                       placeholder="Contoh: 12"
                       required>
            </div>

            {{-- Action --}}
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('rentals.index') }}" class="btn btn-secondary">
                    ← Kembali
                </a>

                <button class="btn btn-primary">
                    Simpan Peminjaman
                </button>
            </div>

        </form>

        <div class="text-center mt-4">
            <a href="{{ route('dashboard') }}" class="text-white text-decoration-none opacity-75">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
