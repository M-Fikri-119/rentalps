<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Unit PlayStation</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card {
            border-radius: 12px;
        }
        .table th {
            background-color: #1e293b;
            color: white;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Data Unit PlayStation</h3>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
                ← Dashboard
            </a>
            <a href="{{ route('units.create') }}" class="btn btn-success">
                + Tambah Unit
            </a>
        </div>
    </div>

    <!-- CARD -->
    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Unit</th>
                        <th>Tipe PS</th>
                        <th>Harga / Jam</th>
                        <th>Status</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($units as $unit)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $unit->nama_unit }}</td>
                            <td>{{ $unit->tipe_ps }}</td>
                            <td>Rp {{ number_format($unit->harga_per_jam, 0, ',', '.') }}</td>
                            <td>
                                @if ($unit->status === 'tersedia')
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Dipakai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('units.edit', $unit->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('units.destroy', $unit->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus unit ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted py-4">
                                Data unit belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
