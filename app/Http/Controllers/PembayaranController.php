<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\KontrakSewa;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('kontrakSewa')->get();
        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $kontrak = KontrakSewa::where('status', 'aktif')->get();
        return view('pembayaran.create', compact('kontrak'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kontrak_sewa_id' => 'required',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|digits:4',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required',
        ]);

        Pembayaran::create($request->all());

        return redirect()->route('pembayaran.index');
    }

    public function show(Pembayaran $pembayaran)
    {
        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('pembayaran.edit', compact('pembayaran'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:0',
            'status' => 'required',
        ]);

        $pembayaran->update($request->all());

        return redirect()->route('pembayaran.index');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return redirect()->route('pembayaran.index');
    }
}