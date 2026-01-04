<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4">Edit Peminjaman</h3>

    <form action="{{ route('rentals.update', $rental->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Peminjam</label>
            <input type="text" name="nama_peminjam"
                   class="form-control"
                   value="{{ $rental->nama_peminjam }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Unit PS</label>
            <select name="unit_id" class="form-select" required>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}"
                        {{ $unit->id == $rental->unit_id ? 'selected' : '' }}>
                        {{ $unit->nama_unit }} - Rp {{ number_format($unit->harga_per_jam) }}/jam
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Durasi (Jam)</label>
            <input type="number" name="lama_sewa"
                   class="form-control"
                   value="{{ $rental->lama_sewa }}" required>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('rentals.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
