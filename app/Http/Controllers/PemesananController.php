<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        return Pemesanan::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required',
            'titik_jemput' => 'required',
            'titik_tujuan' => 'required',
            'jarak_km' => 'required',
            'tarif' => 'required',
            'status' => 'required',
        ]);

        return Pemesanan::create($data);
    }

    public function show($id)
    {
        return Pemesanan::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->update($request->all());
        return $pemesanan;
    }

    public function destroy($id)
    {
        Pemesanan::destroy($id);
        return response()->json(['message' => 'Data dihapus']);
    }
}
