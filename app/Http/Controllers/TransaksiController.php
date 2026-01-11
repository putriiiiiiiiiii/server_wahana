<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Tiket;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Store a newly created transaksi in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id_tiket' => 'required|exists:tiket,id',
                'metode_pembayaran' => 'required|string|in:cash,debit,credit,ewallet',
                'jumlah_bayar' => 'required|integer|min:1',
            ]);

            $transaksi = Transaksi::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses',
                'data' => $transaksi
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
     * Display the specified transaksi.
     */
    public function show(Transaksi $transaksi)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi berhasil diambil',
            'data' => $transaksi
        ], 200);
    }

    /**
     * Display transaksi history for a pengunjung.
     */
    public function history($pengunjung_id)
    {
        try {
            $transaksi = Transaksi::whereHas('tiket', function ($query) use ($pengunjung_id) {
                $query->where('id_pengunjung', $pengunjung_id);
            })->get();

            return response()->json([
                'success' => true,
                'message' => 'Riwayat transaksi berhasil diambil',
                'data' => $transaksi
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat transaksi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
