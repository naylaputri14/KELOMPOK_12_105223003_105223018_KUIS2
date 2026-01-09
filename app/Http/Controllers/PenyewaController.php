<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    public function index()
    {
        $penyewa = Penyewa::with('kontrakSewa')->get();
        return view('penyewa.index', compact('penyewa'));
    }

    public function create()
    {
        return view('penyewa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nomor_telepon' => 'required',
            'nomor_ktp' => 'required|unique:penyewa,nomor_ktp',
            'alamat_asal' => 'required',
            'pekerjaan' => 'required',
        ]);

        Penyewa::create($request->all());

        return redirect()->route('penyewa.index');
    }

    public function show(Penyewa $penyewa)
    {
        $penyewa->load('kontrakSewa');
        return view('penyewa.show', compact('penyewa'));
    }

    public function edit(Penyewa $penyewa)
    {
        return view('penyewa.edit', compact('penyewa'));
    }

    public function update(Request $request, Penyewa $penyewa)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nomor_telepon' => 'required',
            'nomor_ktp' => 'required|unique:penyewa,nomor_ktp,' . $penyewa->id,
            'alamat_asal' => 'required',
            'pekerjaan' => 'required',
        ]);

        $penyewa->update($request->all());

        return redirect()->route('penyewa.index');
    }

    public function destroy(Penyewa $penyewa)
    {
        if ($penyewa->kontrakSewa()->where('status', 'aktif')->count() > 0) {
            return back();
        }

        $penyewa->delete();
        return redirect()->route('penyewa.index');
    }
}