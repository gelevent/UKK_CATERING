<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['pelanggan', 'paketWisata'])->latest()->get();
        return view('dashboard.reservasi.index', compact('reservasi'));
    }

    public function edit($id)
    {
        $reservasi = Reservasi::with(['pelanggan', 'paketWisata'])->findOrFail($id);
        return view('dashboard.reservasi.edit', compact('reservasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status_reservasi_wisata' => 'required',
        ]);

        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update($request->only([
            'status_reservasi_wisata',
        ]));

        return redirect()->route('reservasi.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->delete();

        return redirect()->route('reservasi.index')->with('success', ' Pesanan berhasil dihapus.');
    }


}
