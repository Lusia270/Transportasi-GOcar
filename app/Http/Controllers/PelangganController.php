<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index() {
        return Pelanggan::all();
    }

    public function store(Request $request) {
        return Pelanggan::create($request->all());
    }

    public function show($id) {
        return Pelanggan::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $data = Pelanggan::findOrFail($id);
        $data->update($request->all());
        return $data;
    }

    public function destroy($id) {
        Pelanggan::destroy($id);
        return response()->json(['message'=>'deleted']);
    }
}
