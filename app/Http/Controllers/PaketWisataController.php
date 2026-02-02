<?php

namespace App\Http\Controllers;

use App\Models\PaketWisata;
use App\Http\Requests\PaketWisataRequest;
use Illuminate\Support\Facades\Storage;

class PaketWisataController extends Controller
{
    public function index()
    {
        $paketWisata = PaketWisata::all();
        return view('paket-wisata.index', compact('paketWisata'));
    }

    public function create()
    {
        return view('paket-wisata.create');
    }

    public function store(PaketWisataRequest $request)
    {
        $data = $request->validated();
        
        PaketWisata::create($data);

        return redirect()->route('paket-wisata.index')->with('success', 'Paket Catering berhasil ditambahkan');
    }

    public function show(PaketWisata $paketWisatum)
    {
        return view('paket-wisata.show', compact('paketWisatum'));
    }

    public function edit(PaketWisata $paketWisatum)
    {
        return view('paket-wisata.edit', compact('paketWisatum'));
    }

    public function update(PaketWisataRequest $request, PaketWisata $paketWisatum)
    {
        $data = $request->validated();
        
        $paketWisatum->update($data);

        return redirect()->route('paket-wisata.index')->with('success', 'Paket Catering berhasil diperbarui');
    }

    public function destroy(PaketWisata $paketWisatum)
    {
        // Delete associated files
        for ($i = 1; $i <= 5; $i++) {
            $field = 'foto'.$i;
            if ($paketWisatum->$field) {
                Storage::disk('public')->delete($paketWisatum->$field);
            }
        }

        $paketWisatum->delete();

        return redirect()->route('paket-wisata.index')->with('success', 'Paket Catering berhasil dihapus');
    }
}