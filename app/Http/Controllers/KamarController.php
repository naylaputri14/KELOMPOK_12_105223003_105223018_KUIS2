<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::all();
        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamar,nomor_kamar',
            'tipe' => 'required',
            'harga_bulanan' => 'required|numeric|min:0',
            'fasilitas' => 'required',
        ]);

        Kamar::create($request->all());

        return redirect()->route('kamar.index');
    }

    public function show(Kamar $kamar)
    {
        return view('kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamar,nomor_kamar,' . $kamar->id,
            'tipe' => 'required',
            'harga_bulanan' => 'required|numeric|min:0',
            'fasilitas' => 'required',
        ]);

        $kamar->update($request->all());

        return redirect()->route('kamar.index');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->kontrakSewa()->count() > 0) {
            return back();
        }

        $kamar->delete();
        return redirect()->route('kamar.index');
    }
}