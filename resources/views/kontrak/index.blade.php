@extends('layouts.app')

@section('title', 'Data Kontrak Sewa')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Data Kontrak Sewa</h1>
        <a href="{{ route('kontrak.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Buat Kontrak
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left">Penyewa</th>
                    <th class="border px-4 py-2 text-left">Kamar</th>
                    <th class="border px-4 py-2 text-left">Mulai</th>
                    <th class="border px-4 py-2 text-left">Selesai</th>
                    <th class="border px-4 py-2 text-left">Harga / Bulan</th>
                    <th class="border px-4 py-2 text-left">Status</th>
                    <th class="border px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kontrak as $item)
                    <tr>
                        <td class="border px-4 py-2">
                            {{ $item->penyewa->nama_lengkap }}
                        </td>
                        <td class="border px-4 py-2">
                            {{ $item->kamar->nomor_kamar }}
                        </td>
                        <td class="border px-4 py-2">
                            {{ $item->tanggal_mulai }}
                        </td>
                        <td class="border px-4 py-2">
                            {{ $item->tanggal_selesai }}
                        </td>
                        <td class="border px-4 py-2">
                            Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }}
                        </td>
                        <td class="border px-4 py-2">
                            @if ($item->status === 'aktif')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded text-sm">
                                    Selesai
                                </span>
                            @endif
                        </td>
                        <td class="border px-4 py-2 text-center space-x-2">
                            <a href="{{ route('kontrak.show', $item->id) }}"
                               class="text-blue-600 hover:underline">
                                Detail
                            </a>

                            <a href="{{ route('kontrak.edit', $item->id) }}"
                               class="text-yellow-600 hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('kontrak.destroy', $item->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus kontrak ini?')"
                                        class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">
                            Data kontrak belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
