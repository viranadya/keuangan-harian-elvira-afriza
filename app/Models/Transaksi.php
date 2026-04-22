<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    // WAJIB: Daftarkan semua kolom ini agar bisa disimpan lewat Transaksi::create()
    protected $fillable = [
        'keterangan', 
        'jumlah', 
        'jenis', 
        'tanggal'
    ];
}