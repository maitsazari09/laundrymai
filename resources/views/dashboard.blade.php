
@extends('layouts.laundry')

@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
    <h3 class="text-2xl font-bold">
        Ringkasan Laundry
    </h3>
    <p class="text-stone-500 mt-1">
        Pantau aktivitas dan transaksi laundry kamu.
    </p>
</div>

<!-- STATISTIK -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-stone-100">
        <p class="text-sm text-stone-500">Jumlah Layanan</p>
        <h3 class="text-3xl font-bold mt-3">
            {{ $jumlahLayanan }}
        </h3>
        <p class="text-xs text-stone-400 mt-2">Jenis layanan tersedia</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-stone-100">
        <p class="text-sm text-stone-500">Total Transaksi</p>
        <h3 class="text-3xl font-bold mt-3">
            {{ $jumlahTransaksi }}
        </h3>
        <p class="text-xs text-stone-400 mt-2">Seluruh transaksi masuk</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-stone-100">
        <p class="text-sm text-stone-500">Sedang Diproses</p>
        <h3 class="text-3xl font-bold text-orange-500 mt-3">
            {{ $transaksiProses }}
        </h3>
        <p class="text-xs text-stone-400 mt-2">Pesanan belum selesai</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-stone-100">
        <p class="text-sm text-stone-500">Transaksi Selesai</p>
        <h3 class="text-3xl font-bold text-green-600 mt-3">
            {{ $transaksiSelesai }}
        </h3>
        <p class="text-xs text-stone-400 mt-2">Pesanan telah selesai</p>
    </div>

</div>

<!-- PENDAPATAN -->
<div class="mt-7 bg-[#302820] rounded-2xl p-8 text-white shadow-sm">

    <p class="text-stone-300 text-sm">
        Total Pendapatan
    </p>

    <h2 class="text-4xl font-bold mt-3 text-[#E4C59A]">
        Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
    </h2>

    <p class="text-stone-400 text-sm mt-3">
        Akumulasi nilai seluruh transaksi
    </p>

</div>

<!-- INFORMASI -->
<div class="mt-7 bg-white rounded-2xl border border-stone-100 p-6">

    <h3 class="font-bold text-lg mb-2">
        LaundryKu Management System
    </h3>

    <p class="text-stone-500 text-sm leading-7">
        Kelola layanan laundry, catat transaksi pelanggan,
        pantau status pengerjaan, dan lihat ringkasan
        pendapatan dalam satu sistem.
    </p>

</div>

@endsection
