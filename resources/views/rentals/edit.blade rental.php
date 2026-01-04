<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h5>Edit Peminjaman PS</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('rentals.update', $rental->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" value="{{ $rental->nama_peminjam }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Unit PS</label>
                    <select name="unit_id" class="form-select">
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}"
                                {{ $rental->unit_id == $unit->id ? 'selected' : '' }}>
                                {{ $unit->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Lama Sewa (Jam)</label>
                    <input type="number" name="lama_sewa" value="{{ $rental->lama_sewa }}" class="form-control">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('rentals.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
