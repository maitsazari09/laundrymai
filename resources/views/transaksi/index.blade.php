
@extends('layouts.laundry')

@section('title', 'Rekap Transaksi Laundry')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-sm">

    <div class="flex justify-between mb-5">

        <h3 class="font-bold text-lg">
            Data Transaksi
        </h3>

        <a href="{{ route('transaksi.create') }}"
           class="bg-stone-900 text-white px-4 py-2 rounded">
            + Transaksi Baru
        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-stone-100">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">No HP</th>
                    <th class="p-3">Layanan</th>
                    <th class="p-3">Berat</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($transaksis as $transaksi)

                <tr class="border-b">

                    <td class="p-3">{{ $loop->iteration }}</td>

                    <td class="p-3">
                        {{ $transaksi->nama_pelanggan }}
                    </td>

                    <td class="p-3">
                        {{ $transaksi->no_hp }}
                    </td>

                    <td class="p-3">
                        {{ $transaksi->layanan->nama_layanan }}
                    </td>

                    <td class="p-3">
                        {{ $transaksi->berat }} Kg
                    </td>

                    <td class="p-3">
                        Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </td>

                    <td class="p-3">

                        @if($transaksi->status == 'Proses')
                            <span class="text-orange-600 font-semibold">
                                Proses
                            </span>
                        @else
                            <span class="text-green-600 font-semibold">
                                Selesai
                            </span>
                        @endif

                    </td>

                    <td class="p-3">

                        @if($transaksi->status == 'Proses')

                            <form action="{{ route('transaksi.selesai', $transaksi->id) }}"
                                  method="POST">

                                @csrf
                                @method('PATCH')

                                <button class="text-green-600 font-semibold">
                                    Selesaikan
                                </button>

                            </form>

                        @else

                            <span class="text-stone-400">
                                Selesai
                            </span>

                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection
