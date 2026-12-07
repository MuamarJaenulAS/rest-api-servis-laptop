<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    public function index()
    {
        return response()->json(Servis::with('perangkat.pelanggan')->latest()->paginate(10), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'perangkat_id' => 'required|exists:perangkats,id',
            'keluhan'      => 'required|string',
            'tindakan'     => 'nullable|string|max:255',
            'biaya'        => 'nullable|integer|min:0',
            'status'       => 'nullable|in:Antrean,Proses,Selesai',
        ]);

        $servis = Servis::create($validated);

        return response()->json([
            'message' => 'Data servis berhasil dicatat',
            'data'    => $servis,
        ], 201);
    }

    public function show($id)
    {
        $servis = Servis::with('perangkat.pelanggan')->find($id);
        if (!$servis) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['data' => $servis], 200);
    }

    public function update(Request $request, $id)
    {
        $servis = Servis::find($id);
        if (!$servis) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'perangkat_id' => 'sometimes|required|exists:perangkats,id',
            'keluhan'      => 'sometimes|required|string',
            'tindakan'     => 'nullable|string|max:255',
            'biaya'        => 'nullable|integer|min:0',
            'status'       => 'sometimes|required|in:Antrean,Proses,Selesai',
        ]);

        $servis->update($validated);

        return response()->json([
            'message' => 'Data servis berhasil diperbarui',
            'data'    => $servis,
        ], 200);
    }

    public function destroy($id)
    {
        $servis = Servis::find($id);
        if (!$servis) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        $servis->delete();
        return response()->noContent();
    }
}