<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('pelanggan')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('transaksi.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        Transaksi::create([
            'pelanggan_id' => $request->pelanggan_id,
            'nama_produk'  => $request->nama_produk,
            'harga'        => $request->harga,
            'qty'          => $request->qty,
            'total'        => $request->harga * $request->qty,
        ]);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

   use App\Models\Pelanggan;

public function edit(Transaksi $transaksi)
{
    $pelanggan = Pelanggan::all();

    return view('Transaksi.edit', compact('transaksi', 'pelanggan'));
}

public function update(Request $request, $id)
{
    $transaksi = Transaksi::findOrFail($id);

    $transaksi->update([
    'tanggal'    => $request->tanggal,
    'status'     => $request->status,
    'keterangan' => $request->keterangan,
]);

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Transaksi berhasil diupdate');
}


}
