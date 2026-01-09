@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">

        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Total Kamar</div>
            <div class="text-3xl font-bold text-gray-900">
                {{ $totalKamar }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Kamar Terisi</div>
            <div class="text-3xl font-bold text-green-600">
                {{ $kamarTerisi }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Kamar Tersedia</div>
            <div class="text-3xl font-bold text-blue-600">
                {{ $kamarTersedia }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Pendapatan Bulan Ini</div>
            <div class="text-3xl font-bold text-indigo-600">
                Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Total Tunggakan</div>
            <div class="text-3xl font-bold text-red-600">
                Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
            </div>
        </div>
    </div>
</div>
@endsection
