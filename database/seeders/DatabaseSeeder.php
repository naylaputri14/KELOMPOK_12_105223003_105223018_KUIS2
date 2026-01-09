<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\KontrakSewa;
use App\Models\Pembayaran;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $tipeKamar = ['standard', 'deluxe', 'vip'];

        for ($i = 1; $i <= 20; $i++) {
            Kamar::create([
                'nomor_kamar' => 'K' . $i,
                'tipe' => $tipeKamar[$i % 3],
                'harga_bulanan' => match ($tipeKamar[$i % 3]) {
                    'standard' => 600000,
                    'deluxe' => 900000,
                    'vip' => 1200000,
                },
                'fasilitas' => 'AC, WiFi, Kamar Mandi Dalam',
                'status' => 'tersedia',
            ]);
        }

        for ($i = 1; $i <= 10; $i++) {
            Penyewa::create([
                'nama_lengkap' => 'Penyewa ' . $i,
                'nomor_telepon' => '0812345678' . $i,
                'nomor_ktp' => '320012341234' . $i,
                'alamat_asal' => 'Alamat Penyewa ' . $i,
                'pekerjaan' => 'Mahasiswa',
            ]);
        }

        $penyewaList = Penyewa::take(8)->get();
        $kamarList = Kamar::where('status', 'tersedia')->take(8)->get();

        foreach ($penyewaList as $index => $penyewa) {
            $kamar = $kamarList[$index];

            $kontrak = KontrakSewa::create([
                'penyewa_id' => $penyewa->id,
                'kamar_id' => $kamar->id,
                'tanggal_mulai' => now()->subMonths(2),
                'tanggal_selesai' => now()->addMonths(6),
                'harga_bulanan' => $kamar->harga_bulanan,
                'status' => 'aktif',
            ]);

            $kamar->update([
                'status' => 'terisi',
            ]);

            for ($bulan = 1; $bulan <= 2; $bulan++) {
                Pembayaran::create([
                    'kontrak_sewa_id' => $kontrak->id,
                    'bulan' => $bulan,
                    'tahun' => now()->year,
                    'jumlah_bayar' => $kontrak->harga_bulanan,
                    'tanggal_bayar' => now()->subMonths($bulan),
                    'status' => ($bulan == 1) ? 'lunas' : 'tertunggak',
                    'keterangan' => ($bulan == 1)
                        ? 'Pembayaran tepat waktu'
                        : 'Belum dibayar',
                ]);
            }
        }
    }
}