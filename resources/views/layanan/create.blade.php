
@extends('layouts.laundry')

@section('title', 'Tambah Layanan')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-sm max-w-xl">

    <form action="{{ route('layanan.store') }}" method="POST">

        @csrf

        <div class="mb-4">
            <label>Nama Layanan</label>

            <input type="text"
                   name="nama_layanan"
                   class="w-full border rounded p-2 mt-1"
                   required>

            @error('nama_layanan')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label>Harga Per Kg</label>

            <input type="text"
                   name="harga_per_kg"
                   id="harga_per_kg"
                   value="{{ old('harga_per_kg') }}"
                   inputmode="numeric"
                   autocomplete="off"
                   data-thousands-input
                   class="w-full border rounded p-2 mt-1"
                   required>

            @error('harga_per_kg')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label>Estimasi Pengerjaan</label>

            <input type="text"
                   name="estimasi"
                   class="w-full border rounded p-2 mt-1"
                   placeholder="Contoh: 3-4 hari"
                   required>
        </div>

        <button class="bg-stone-900 text-white px-5 py-2 rounded">
            Simpan
        </button>

        <a href="{{ route('layanan.index') }}"
           class="ml-3 text-stone-600">
            Kembali
        </a>

    </form>

</div>

@endsection
