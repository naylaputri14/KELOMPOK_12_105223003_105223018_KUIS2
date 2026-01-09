@extends('layouts.app')

@section('title', 'Data Penyewa')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Data Penyewa</h1>
        <a href="{{ route('penyewa.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Penyewa
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left">Nama</th>
                    <th class="border px-4 py-2 text-left">Telepon</th>
                    <th class="border px-4 py-2 text-left">Pekerjaan</th>
                    <th class="border px-4 py-2 text-left">Kamar Disewa</th>
                    <th class="border px-4 py-2 text-left">Status Kontrak</th>
                    <th class="border px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penyewa as $item)
                    @php
                        $kontrakAktif = $item->kontrakSewa->where('status', 'aktif')->first();
                    @endphp
                    <tr>
                        <td class="border px-4 py-2">{{ $item->nama_lengkap }}</td>
                        <td class="border px-4 py-2">{{ $item->nomor_telepon }}</td>
                        <td class="border px-4 py-2">{{ $item->pekerjaan }}</td>
                        <td class="border px-4 py-2">
                            @if ($kontrakAktif)
                                {{ $kontrakAktif->kamar->nomor_kamar }}
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                        <td class="border px-4 py-2">
                            @if ($kontrakAktif)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-sm">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>
                        <td class="border px-4 py-2 text-center space-x-2">
                            <a href="{{ route('penyewa.show', $item->id) }}"
                               class="text-blue-600 hover:underline">Detail</a>

                            <a href="{{ route('penyewa.edit', $item->id) }}"
                               class="text-yellow-600 hover:underline">Edit</a>

                            <form action="{{ route('penyewa.destroy', $item->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')"
                                        class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">
                            Data penyewa belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection