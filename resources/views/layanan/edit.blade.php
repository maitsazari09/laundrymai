
@extends('layouts.laundry')

@section('title', 'Edit Layanan')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-sm max-w-xl">

    <form action="{{ route('layanan.update', $layanan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Nama Layanan</label>

            <input type="text"
                   name="nama_layanan"
                   value="{{ $layanan->nama_layanan }}"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        <div class="mb-4">
            <label>Harga Per Kg</label>

            <input type="text"
                   name="harga_per_kg"
                   id="harga_per_kg"
                   value="{{ old('harga_per_kg', number_format((float) $layanan->harga_per_kg, 0, ',', '.')) }}"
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
                   value="{{ $layanan->estimasi }}"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        <button class="bg-stone-900 text-white px-5 py-2 rounded">
            Simpan Perubahan
        </button>

    </form>

</div>

@endsection
