<?php

namespace App\Http\Controllers;

use App\Models\Wahana;
use Illuminate\Http\Request;

class WahanaController extends Controller
{
    /**
     * Display a listing of wahana.
     */
    public function index()
    {
        $wahana = Wahana::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar wahana berhasil diambil',
            'data' => $wahana
        ], 200);
    }

    /**
     * Store a newly created wahana in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'kapasitas' => 'required|integer|min:1',
                'harga' => 'required|integer|min:1',
            ]);

            $wahana = Wahana::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Wahana berhasil dibuat',
                'data' => $wahana
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified wahana.
     */
    public function show(Wahana $wahana)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail wahana berhasil diambil',
            'data' => $wahana
        ], 200);
    }

    /**
     * Update the specified wahana in storage.
     */
    public function update(Request $request, Wahana $wahana)
    {
        try {
            $validated = $request->validate([
                'nama' => 'sometimes|required|string|max:255',
                'kapasitas' => 'sometimes|required|integer|min:1',
                'harga' => 'sometimes|required|integer|min:1',
            ]);

            $wahana->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Wahana berhasil diperbarui',
                'data' => $wahana
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified wahana from storage.
     */
    public function destroy(Wahana $wahana)
    {
        try {
            $wahana->delete();

            return response()->json([
                'success' => true,
                'message' => 'Wahana berhasil dihapus',
                'data' => $wahana
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus wahana',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
