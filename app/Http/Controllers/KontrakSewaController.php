<?php

namespace App\Http\Controllers;

use App\Models\KontrakSewa;
use App\Models\Penyewa;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KontrakSewaController extends Controller
{
    public function index()
    {
        $kontrak = KontrakSewa::with(['penyewa', 'kamar'])->get();
        return view('kontrak.index', compact('kontrak'));
    }

    public function create()
    {
        $penyewa = Penyewa::all();
        $kamar = Kamar::where('status', 'tersedia')->get();
        return view('kontrak.create', compact('penyewa', 'kamar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id' => 'required',
            'kamar_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'harga_bulanan' => 'required|numeric|min:0',
        ]);

        $kontrak = KontrakSewa::create($request->all());

        Kamar::where('id', $request->kamar_id)
            ->update(['status' => 'terisi']);

        return redirect()->route('kontrak.index');
    }

    public function show(KontrakSewa $kontrak)
    {
        $kontrak->load(['penyewa', 'kamar', 'pembayaran']);
        return view('kontrak.show', compact('kontrak'));
    }

    public function edit(KontrakSewa $kontrak)
    {
        return view('kontrak.edit', compact('kontrak'));
    }

    public function update(Request $request, KontrakSewa $kontrak)
    {
        $request->validate([
            'status' => 'required',
        ]);

        $kontrak->update($request->only('status'));

        if ($request->status === 'selesai') {
            $kontrak->kamar->update(['status' => 'tersedia']);
        }

        return redirect()->route('kontrak.index');
    }

    public function destroy(KontrakSewa $kontrak)
    {
        $kontrak->kamar->update(['status' => 'tersedia']);
        $kontrak->delete();

        return redirect()->route('kontrak.index');
    }
}