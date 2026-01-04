<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Unit PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h5>Edit Unit PlayStation</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('units.update', $unit->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Unit</label>
                    <input type="text" name="nama_unit" value="{{ $unit->nama_unit }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tipe PS</label>
                    <input type="text" name="tipe_ps" value="{{ $unit->tipe_ps }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Harga per Jam</label>
                    <input type="number" name="harga_per_jam" value="{{ $unit->harga_per_jam }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="tersedia" {{ $unit->status=='tersedia'?'selected':'' }}>Tersedia</option>
                        <option value="dipakai" {{ $unit->status=='dipakai'?'selected':'' }}>Dipakai</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('units.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
