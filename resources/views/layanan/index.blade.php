
@extends('layouts.laundry')

@section('title', 'Data Layanan')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-sm">

    <div class="flex justify-between mb-5">

        <h3 class="font-bold text-lg">
            Daftar Layanan Laundry
        </h3>

        <a href="{{ route('layanan.create') }}"
           class="bg-stone-900 text-white px-4 py-2 rounded">
            + Tambah Layanan
        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-stone-100">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Layanan</th>
                    <th class="p-3">Harga/Kg</th>
                    <th class="p-3">Estimasi</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($layanans as $layanan)

                <tr class="border-b">

                    <td class="p-3">{{ $loop->iteration }}</td>

                    <td class="p-3">
                        {{ $layanan->nama_layanan }}
                    </td>

                    <td class="p-3">
                        Rp{{ number_format($layanan->harga_per_kg, 0, ',', '.') }}
                    </td>

                    <td class="p-3">
                        {{ $layanan->estimasi }}
                    </td>

                    <td class="p-3">

                        <a href="{{ route('layanan.edit', $layanan->id) }}"
                           class="text-blue-600">
                            Edit
                        </a>

                        <form action="{{ route('layanan.destroy', $layanan->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Hapus layanan ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 ml-2">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection
