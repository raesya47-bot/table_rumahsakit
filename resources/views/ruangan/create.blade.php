@extends('layouts.app')

@section('title', 'Tambah Ruangan')

@section('content')
    <h1>Tambah Ruangan</h1>

    <form action="{{ route('ruangan.store\') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Ruangan</label>
            <input type="text" name="nama_ruangan" class="form-control" required>
            @error('nama_ruangan') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Harga per Malam</label>
            <input type="number" name="harga_per_malam" class="form-control" required>
            @error('harga_per_malam') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
