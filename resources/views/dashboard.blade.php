<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Rental PS</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(
                rgba(10,15,35,0.85),
                rgba(10,15,35,0.85)
            ),
            url('https://images.unsplash.com/photo-1605902711622-cfb43c4437d1');
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        .glass {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(14px);
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .stat-card h3 {
            font-weight: 700;
        }

        .stat-card small {
            color: #dcdcdc;
        }

        .btn-glow {
            background: linear-gradient(135deg, #6f7cff, #5562ea);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
        }

        .btn-glow:hover {
            opacity: 0.9;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand">RENTAL PS — Admin Panel</span>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">
            Logout
        </button>
    </form>
</nav>

<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-5">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-light">
            Sistem manajemen rental PlayStation untuk mengelola unit, peminjaman,
            dan monitoring pendapatan.
        </p>
    </div>

    <!-- STATISTIC -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="glass p-4 stat-card">
                <small>Total Unit PS</small>
                <h3>{{ $totalUnits ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass p-4 stat-card">
                <small>Rental Aktif</small>
                <h3>{{ $activeRentals ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass p-4 stat-card">
                <small>Total Pendapatan</small>
                <h3>Rp {{ number_format($totalIncome ?? 0,0,',','.') }}</h3>
            </div>
        </div>

    </div>

    <!-- MENU -->
    <div class="row g-4">

        <div class="col-md-6">
            <div class="glass p-4 h-100">
                <h5 class="fw-bold mb-3">Manajemen Unit PS</h5>
                <p class="text-light">
                    Tambah, ubah, dan hapus unit PlayStation yang tersedia
                    beserta harga sewanya.
                </p>
                <a href="{{ route('units.index') }}" class="btn btn-glow">
                    Kelola Unit
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="glass p-4 h-100">
                <h5 class="fw-bold mb-3">Manajemen Rental</h5>
                <p class="text-light">
                    Kelola data peminjaman PlayStation, durasi sewa,
                    serta total harga secara otomatis.
                </p>
                <a href="{{ route('rentals.index') }}" class="btn btn-glow">
                    Kelola Rental
                </a>
            </div>
        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
