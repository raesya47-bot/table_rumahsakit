@extends('layouts.app')

@section('title', 'Daftar Ruangan')

@section('content')
    <h1>Daftar Ruangan</h1>

    <a href="{{ route('ruangan.create') }}" class="btn btn-primary mb-3">+ Tambah Ruangan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Ruangan</th>
                <th>Harga per Malam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ruangans as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $r->nama_ruangan }}</td>
                <td>Rp {{ number_format($r->harga_per_malam,0,',','.') }}</td>
                <td>
                    <a href="{{ route('ruangan.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('ruangan.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4">Belum ada data ruangan.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
