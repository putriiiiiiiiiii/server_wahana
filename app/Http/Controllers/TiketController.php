<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use App\Models\Pengunjung;
use App\Models\Wahana;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    /**
     * Store a newly created tiket in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id_pengunjung' => 'required|exists:pengunjung,id',
                'id_wahana' => 'required|exists:wahana,id',
                'tipe' => 'required|string|in:child,adult,student',
                'total_bayar' => 'required|integer|min:1',
            ]);

            $tiket = Tiket::create($validated);
            $tiket = $tiket->load('pengunjung', 'wahana');

            return response()->json([
                'success' => true,
                'message' => 'Tiket berhasil dibuat',
                'data' => $tiket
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
     * Display tiket for a pengunjung.
     */
    public function index(Request $request)
    {
        $pengunjung_id = $request->query('pengunjung_id');
        $tiket = Tiket::with('pengunjung', 'wahana')
                       ->where('id_pengunjung', $pengunjung_id)
                       ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar tiket berhasil diambil',
            'data' => $tiket
        ], 200);
    }

    /**
     * Display the specified tiket.
     */
    public function show(Tiket $tiket)
    {
        $tiket = $tiket->load('pengunjung', 'wahana');

        return response()->json([
            'success' => true,
            'message' => 'Detail tiket berhasil diambil',
            'data' => $tiket
        ], 200);
    }
}
