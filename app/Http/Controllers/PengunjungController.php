<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use Illuminate\Http\Request;

class PengunjungController extends Controller
{
    /**
     * Store a newly created pengunjung in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'kontak' => 'required|string|max:255',
                'email' => 'required|email|unique:pengunjung,email',
            ]);

            $pengunjung = Pengunjung::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran pengunjung berhasil',
                'data' => $pengunjung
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
     * Display the specified pengunjung.
     */
    public function show(Pengunjung $pengunjung)
    {
        $tiket = $pengunjung->tiket;
        return response()->json([
            'success' => true,
            'message' => 'Detail pengunjung berhasil diambil',
            'data' => $pengunjung,
            'tiket' => $tiket
        ], 200);
    }
}
