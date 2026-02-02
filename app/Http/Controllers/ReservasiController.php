<?php

namespace App\Http\Controllers;

use App\Models\PaketWisata;
use App\Models\Pelanggan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{


    public function create($paket_id)
    {
        $paket = PaketWisata::findOrFail($paket_id);
        $pelanggan = Pelanggan::where('id_user', Auth::id())->first();

        return view('reservasi.create', [
            'paket' => $paket,
            'pelanggan' => $pelanggan
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id' => 'required|exists:paket_wisata,id',
            'tgl_reservasi' => 'required|date|after:today',
            'jumlah_peserta' => 'required|integer|min:1',
        ]);

        $paket = PaketWisata::find($request->paket_id);
        $pelanggan = Pelanggan::where('id_user', Auth::id())->first();

        $reservasi = Reservasi::create([
            'id_pelanggan' => $pelanggan->id,
            'id_paket' => $paket->id,
            'tgl_reservasi_wisata' => $request->tgl_reservasi,
            'harga' => $paket->harga_per_pack,
            'jumlah_peserta' => $request->jumlah_peserta,
            'total_bayar' => $paket->harga_per_pack * $request->jumlah_peserta,
            'status_reservasi_wisata' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'reservasi' => $reservasi,
            'message' => 'Pesanan berhasil dibuat'
        ]);
    }

    public function uploadPayment(Request $request, $id)
    {
        try {
            $request->validate([
                'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Added max 2MB
            ], [
                'bukti_transfer.required' => 'File bukti transfer wajib diisi',
                'bukti_transfer.image' => 'File harus berupa gambar',
                'bukti_transfer.mimes' => 'Format file harus jpeg, png, atau jpg',
                'bukti_transfer.max' => 'Ukuran file maksimal 2MB'
            ]);

            $reservasi = Reservasi::findOrFail($id);

            // Verify that the reservation belongs to the authenticated user
            if ($reservasi->pelanggan->id_user !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Anda tidak memiliki akses ke pesanan ini'
                ], 403);
            }

            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');

                // Generate unique filename
                $filename = 'payment_' . time() . '_' . $reservasi->id . '.' . $file->getClientOriginalExtension();

                // Store file
                $path = $file->storeAs('payment-proofs', $filename, 'public');

                // Update reservation
                $reservasi->file_bukti_tf = $path;
                $reservasi->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Bukti transfer berhasil diupload, transfer kamu akan dikonfirmasi oleh admin.',
                    'path' => $path
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Tidak ada file yang diupload'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload bukti transfer: ' . $e->getMessage()
            ], 500);
        }
    }
}