<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with('ruangan')->get();
        return view('pembayaran.index', compact('pembayarans'));
    }

    public function create()
    {
        $ruangans = Ruangan::all(); // ambil semua ruangan untuk dropdown
        return view('pembayaran.create', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $ruangan = Ruangan::findOrFail($request->ruangan_id);
        $jumlah_bayar = $ruangan->harga_per_malam * $request->lama_nginap;

        Pembayaran::create([
            'nama_pasien' => $request->nama_pasien,
            'ruangan_id' => $request->ruangan_id,
            'lama_nginap' => $request->lama_nginap,
            'jumlah_bayar' => $jumlah_bayar,
        ]);

        return redirect()->route('pembayaran.index');
    }
}
