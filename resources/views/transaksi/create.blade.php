
@extends('layouts.laundry')

@section('title', 'Tambah Transaksi')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-sm max-w-xl">

    <form action="{{ route('transaksi.store') }}" method="POST">

        @csrf

        <div class="mb-4">
            <label>Nama Pelanggan</label>

            <input type="text"
                   name="nama_pelanggan"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        <div class="mb-4">
            <label>Nomor HP</label>

            <input type="text"
                   name="no_hp"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        <div class="mb-4">
            <label>Jenis Layanan</label>

            <select name="layanan_id"
                    class="w-full border rounded p-2 mt-1"
                    @disabled($layanans->isEmpty())
                    required>

                <option value="">Pilih Layanan</option>

                @foreach($layanans as $layanan)

                    <option value="{{ $layanan->id }}">
                        {{ $layanan->nama_layanan }}
                        - Rp{{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/kg
                    </option>

                @endforeach

            </select>

            @if($layanans->isEmpty())
                <p class="text-amber-700 text-sm mt-2">
                    Belum ada layanan yang tersedia. Minta admin menambahkan layanan terlebih dahulu.
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('layanan.create') }}" class="underline font-semibold">
                            Tambah layanan
                        </a>
                    @endif
                </p>
            @endif
        </div>

        <div class="mb-4">
            <label>Berat Cucian (Kg)</label>

            <input type="number"
                   name="berat"
                   step="0.01"
                   min="0.01"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        <button class="bg-stone-900 text-white px-5 py-2 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                @disabled($layanans->isEmpty())>
            Simpan Transaksi
        </button>

    </form>

</div>

@endsection
