<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $fillable = ['nama_ruangan', 'harga_per_malam'];

    public function pembayarans()
    {
        return $this->hasMany(\App\Models\Pembayaran::class);
    }
}
