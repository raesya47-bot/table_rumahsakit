<!DOCTYPE html>
<html>
<head>
    <title>Edit Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Pembayaran</h2>
    <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" class="form-control" value="{{ $pembayaran->nama_pasien }}" required>
        </div>
        <div class="mb-3">
            <label>Ruangan</label>
            <input type="text" name="nama_ruangan" class="form-control" value="{{ $pembayaran->nama_ruangan }}" required>
        </div>
        <div class="mb-3">
            <label>Lama Nginap (hari)</label>
            <input type="number" name="lama_nginap" class="form-control" value="{{ $pembayaran->lama_nginap }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
