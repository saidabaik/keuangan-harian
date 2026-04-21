<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
   // Menampilkan semua data
    public function index()
    {
        $data = Transaksi::all();
        return view('transaksi.index', compact('data'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('transaksi.create');
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date',
        ]);

        Transaksi::create([
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'jenis' => $request->jenis,
            'tanggal' => $request->tanggal,
        ]);

        return redirect('/transaksi')
                ->with('success', 'Data berhasil ditambahkan');
    }
}
