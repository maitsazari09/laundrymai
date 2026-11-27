<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Layanan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahLayanan = Layanan::count();

        $jumlahTransaksi = Transaksi::count();

        $transaksiProses = Transaksi::where(
            'status', 'Proses'
        )->count();

        $transaksiSelesai = Transaksi::where(
            'status', 'Selesai'
        )->count();

        $totalPendapatan = Transaksi::sum('total_harga');

        return view('dashboard', compact(
            'jumlahLayanan',
            'jumlahTransaksi',
            'transaksiProses',
            'transaksiSelesai',
            'totalPendapatan'
        ));
    }
}
