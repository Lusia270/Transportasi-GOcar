<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index() {
        return Pembayaran::with('pemesanan')->get();
    }

    public function store(Request $request) {
        return Pembayaran::create($request->all());
    }

    public function show($id) {
        return Pembayaran::with('pemesanan')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $data = Pembayaran::findOrFail($id);
        $data->update($request->all());
        return $data;
    }

    public function destroy($id) {
        Pembayaran::destroy($id);
        return response()->json(['message'=>'deleted']);
    }
}
