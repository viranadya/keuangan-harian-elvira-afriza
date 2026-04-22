<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // 💰 INDEX (tanpa search)
    public function index()
    {
        $data = Transaksi::orderBy('tanggal', 'desc')->get();

        // hitung saldo
        $saldo = 0;
        foreach ($data as $t) {
            if ($t->jenis == 'masuk') {
                $saldo += $t->jumlah;
            } else {
                $saldo -= $t->jumlah;
            }
        }

        return view('index', compact('data', 'saldo'));
    }

    // halaman form
    public function create()
    {
        return view('create');
    }

    // simpan data
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required',
            'jumlah' => 'required|numeric',
            'jenis' => 'required|in:masuk,keluar'
        ]);

        Transaksi::create($request->all());

        return redirect('/transaksi')->with('success', 'Data berhasil ditambahkan');
    }
}