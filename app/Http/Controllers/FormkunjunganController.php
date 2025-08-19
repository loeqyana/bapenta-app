<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormKunjungan;


class FormkunjunganController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_mahram' => 'required',
            'semester' => 'required',
            'kamar' => 'required',
        ]);

        FormKunjungan::create([
            'id_mahram' => $request->id_mahram,
            'semester' => $request->semester,
            'kamar' => $request->kamar,
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }
}
