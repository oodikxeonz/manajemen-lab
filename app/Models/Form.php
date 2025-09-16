<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'nama_peminjam',
        'jumlah',
        'lab',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
