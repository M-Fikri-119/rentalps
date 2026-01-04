<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman PlayStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Peminjaman PlayStation</h3>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>

    <a href="{{ route('rentals.create') }}" class="btn btn-primary mb-3">
        + Tambah Peminjaman
    </a>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Unit PS</th>
                        <th>Durasi</th>
                        <th>Total Harga</th>
                        <th>Waktu Sisa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($rentals as $rental)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $rental->nama_peminjam }}</td>
                        <td>{{ $rental->unit->nama_unit }}</td>
                        <td>{{ $rental->lama_sewa }} Jam</td>
                        <td>Rp {{ number_format($rental->total_harga) }}</td>

                        <td>
                            <span class="badge bg-info text-dark countdown"
                                  data-start="{{ $rental->waktu_mulai }}"
                                  data-hours="{{ $rental->lama_sewa }}">
                                Loading...
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('rentals.edit', $rental->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('rentals.destroy', $rental->id) }}"
                                  method="POST"
                                  style="display:inline-block"
                                  onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

<script>
function updateCountdown() {
    document.querySelectorAll('.countdown').forEach(el => {
        const start = new Date(el.dataset.start.replace(' ', 'T'));
        const hours = parseInt(el.dataset.hours);

        const end = new Date(start.getTime() + hours * 3600 * 1000);
        const now = new Date();
        const diff = end - now;

        if (diff <= 0) {
            el.innerText = 'HABIS';
            el.classList.replace('bg-info', 'bg-danger');
            return;
        }

        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);

        el.innerText = `${h}j ${m}m ${s}d`;
    });
}

updateCountdown();
setInterval(updateCountdown, 1000);
</script>

</body>
</html>
