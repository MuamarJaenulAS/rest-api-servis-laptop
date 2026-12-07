<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perangkat;
use Illuminate\Http\Request;

class PerangkatController extends Controller
{
    public function index()
    {
        return response()->json(Perangkat::with('pelanggan')->latest()->paginate(10), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id'  => 'required|exists:pelanggans,id',
            'merk'          => 'required|string|max:100',
            'model'         => 'required|string|max:100',
            'serial_number' => 'required|string|max:100|unique:perangkats,serial_number',
        ]);

        $perangkat = Perangkat::create($validated);

        return response()->json([
            'message' => 'Data perangkat berhasil ditambahkan',
            'data'    => $perangkat,
        ], 201);
    }

    public function show($id)
    {
        $perangkat = Perangkat::with(['pelanggan', 'servis'])->find($id);
        if (!$perangkat) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['data' => $perangkat], 200);
    }

    public function update(Request $request, $id)
    {
        $perangkat = Perangkat::find($id);
        if (!$perangkat) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'pelanggan_id'  => 'sometimes|required|exists:pelanggans,id',
            'merk'          => 'sometimes|required|string|max:100',
            'model'         => 'sometimes|required|string|max:100',
            'serial_number' => 'sometimes|required|string|max:100|unique:perangkats,serial_number,' . $id,
        ]);

        $perangkat->update($validated);

        return response()->json([
            'message' => 'Data perangkat berhasil diperbarui',
            'data'    => $perangkat,
        ], 200);
    }

    public function destroy($id)
    {
        $perangkat = Perangkat::find($id);
        if (!$perangkat) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        $perangkat->delete();
        return response()->noContent();
    }
}