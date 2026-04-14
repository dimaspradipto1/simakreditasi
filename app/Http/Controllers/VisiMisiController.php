<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $program_studi_id = $request->query('program_studi_id') ?? $request->programstudi;
        
        if (!$program_studi_id) {
            return redirect()->route('programstudi.index')->with('error', 'Program Studi tidak ditemukan.');
        }

        $programstudi = \App\Models\ProgramStudi::findOrFail($program_studi_id);
        $visimisi = VisiMisi::where('program_studi_id', $program_studi_id)->first();

        // If not exists, create an empty one
        if (!$visimisi) {
            $visimisi = VisiMisi::create([
                'program_studi_id' => $program_studi_id,
                'visi' => '-',
                'misi' => '-',
                'tujuan' => '-',
                'sasaran' => '-',
            ]);
        }

        return view('pages.visimisi.index', compact('visimisi', 'programstudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VisiMisi $visimisi)
    {
        $request->validate([
            'visi' => 'required',
            'misi' => 'required',
        ]);

        $visimisi->update($request->all());

        return redirect()->back()->with('success', 'Visi dan Misi berhasil diperbarui.');
    }
}
