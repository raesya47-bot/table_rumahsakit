@extends('layouts.app')

@section('title', 'Edit Ruangan')

@section('content')
    <h1>Edit Ruangan</h1>

    <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Ruangan</label>
            <input type="text" name="nama_ruangan" class="form-control" value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" required>
            @error('nama_ruangan') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Harga per Malam</label>
            <input type="number" name="harga_per_malam" class="form-control" value="{{ old('harga_per_malam', $ruangan->harga_per_malam) }}" required>
            @error('harga_per_malam') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
