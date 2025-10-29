<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = ['nama_pasien', 'ruangan_id', 'lama_nginap', 'jumlah_bayar'];

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }
}
