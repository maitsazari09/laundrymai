<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('layanan')
            ->latest()
            ->get();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $layanans = Layanan::all();

        return view('transaksi.create', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'layanan_id' => 'required|exists:layanans,id',
            'berat' => 'required|numeric|gt:0',
        ]);

        $layanan = Layanan::findOrFail(
            $request->layanan_id
        );

        $total = $request->berat * $layanan->harga_per_kg;

        Transaksi::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'layanan_id' => $layanan->id,
            'berat' => $request->berat,
            'total_harga' => $total,
            'status' => 'Proses',
            'tanggal_masuk' => now()->toDateString(),
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function selesai(Transaksi $transaksi)
    {
        $transaksi->update([
            'status' => 'Selesai',
            'tanggal_selesai' => now()->toDateString(),
        ]);

        return back()->with(
            'success',
            'Status transaksi berhasil diperbarui.'
        );
    }
}