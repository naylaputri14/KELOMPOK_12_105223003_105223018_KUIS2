@extends('layouts.app')

@section('title', 'Data Pembayaran')

@section('content')
<div class="w-full px-6">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-3xl font-bold">Data Pembayaran</h1>

        <a href="{{ route('pembayaran.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Input Pembayaran
        </a>
    </div>

    <table class="w-full border border-black">
        <thead class="bg-gray-100">
            <tr>
                <th class="border border-black px-4 py-2 text-left">Penyewa</th>
                <th class="border border-black px-4 py-2 text-left">Kamar</th>
                <th class="border border-black px-4 py-2 text-left">Bulan / Tahun</th>
                <th class="border border-black px-4 py-2 text-left">Jumlah</th>
                <th class="border border-black px-4 py-2 text-left">Tanggal Bayar</th>
                <th class="border border-black px-4 py-2 text-left">Status</th>
                <th class="border border-black px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pembayaran as $item)
                <tr>
                    <td class="border border-black px-4 py-2">
                        {{ $item->kontrakSewa->penyewa->nama_lengkap }}
                    </td>
                    <td class="border border-black px-4 py-2">
                        {{ $item->kontrakSewa->kamar->nomor_kamar }}
                    </td>
                    <td class="border border-black px-4 py-2">
                        {{ $item->bulan }} / {{ $item->tahun }}
                    </td>
                    <td class="border border-black px-4 py-2">
                        Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                    </td>
                    <td class="border border-black px-4 py-2">
                        {{ $item->tanggal_bayar }}
                    </td>
                    <td class="border border-black px-4 py-2">
                        @if ($item->status === 'lunas')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded">
                                Lunas
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded">
                                Tertunggak
                            </span>
                        @endif
                    </td>
                    <td class="border border-black px-4 py-2 text-center space-x-2">
                        <a href="{{ route('pembayaran.show', $item->id) }}"
                           class="text-blue-600 hover:underline">
                            Detail
                        </a>
                        <a href="{{ route('pembayaran.edit', $item->id) }}"
                           class="text-orange-500 hover:underline">
                            Edit
                        </a>
                        <form action="{{ route('pembayaran.destroy', $item->id) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 hover:underline"
                                    onclick="return confirm('Yakin hapus pembayaran?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection