<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        return response()->json(Pelanggan::latest()->paginate(10), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:120',
            'no_hp'  => 'required|string|max:25',
            'alamat' => 'required|string',
        ]);

        $pelanggan = Pelanggan::create($validated);

        return response()->json([
            'message' => 'Data pelanggan berhasil ditambahkan',
            'data'    => $pelanggan,
        ], 201);
    }

    public function show($id)
    {
        $pelanggan = Pelanggan::with('perangkats')->find($id);
        if (!$pelanggan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['data' => $pelanggan], 200);
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::find($id);
        if (!$pelanggan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama'   => 'sometimes|required|string|max:120',
            'no_hp'  => 'sometimes|required|string|max:25',
            'alamat' => 'sometimes|required|string',
        ]);

        $pelanggan->update($validated);

        return response()->json([
            'message' => 'Data pelanggan berhasil diperbarui',
            'data'    => $pelanggan,
        ], 200);
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::find($id);
        if (!$pelanggan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        $pelanggan->delete();
        return response()->noContent();
    }
}