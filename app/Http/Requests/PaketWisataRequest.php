<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaketWisataRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'fasilitas' => 'required|string',
            'harga_per_pack' => 'required|integer|min:0',
            'foto1' => 'nullable',
            'foto2' => 'nullable',
            'foto3' => 'nullable',
            'foto4' => 'nullable',
            'foto5' => 'nullable',
        ];
    }
}