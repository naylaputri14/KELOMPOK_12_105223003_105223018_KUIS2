@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
<div class="space-y-6">

    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Daftar Kamar</h1>

        <a href="{{ route('kamar.create') }}"
           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + Tambah Kamar
        </a>
    </div>

    <form method="GET" class="flex flex-wrap gap-4">
        <select name="status" class="rounded-md border-gray-300 shadow-sm">
            <option value="">Semua Status</option>
            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
        </select>

        <select name="tipe" class="rounded-md border-gray-300 shadow-sm">
            <option value="">Semua Tipe</option>
            <option value="standard" {{ request('tipe') == 'standard' ? 'selected' : '' }}>Standard</option>
            <option value="deluxe" {{ request('tipe') == 'deluxe' ? 'selected' : '' }}>Deluxe</option>
            <option value="vip" {{ request('tipe') == 'vip' ? 'selected' : '' }}>VIP</option>
        </select>

        <button type="submit"
                class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded">
            Filter
        </button>
    </form>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Kamar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($kamars as $kamar)
                    <tr>
                        <td class="px-6 py-4">{{ $kamar->nomor_kamar }}</td>
                        <td class="px-6 py-4 capitalize">{{ $kamar->tipe }}</td>
                        <td class="px-6 py-4">
                            Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($kamar->status == 'tersedia')
                                <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">
                                    Tersedia
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">
                                    Terisi
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <a href="{{ route('kamar.edit', $kamar->id) }}"
                               class="text-blue-600 hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('kamar.destroy', $kamar->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Belum ada data kamar
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection