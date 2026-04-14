<?php

namespace App\Http\Controllers;

use App\DataTables\KerjaSamaDataTable;
use App\Models\KerjaSama;
use Illuminate\Http\Request;

class KerjaSamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, KerjaSamaDataTable $dataTable)
    {
        $program_studi_id = $request->query('program_studi_id') ?? $request->programstudi;
        
        if (!$program_studi_id) {
            return redirect()->route('programstudi.index')->with('error', 'Program Studi tidak ditemukan.');
        }

        $programstudi = \App\Models\ProgramStudi::findOrFail($program_studi_id);
        
        return $dataTable->with('program_studi_id', $program_studi_id)
            ->render('pages.kerjasama.index', compact('programstudi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $programstudi = \App\Models\ProgramStudi::findOrFail($request->program_studi_id);
        return view('pages.kerjasama.create', compact('programstudi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'program_studi_id' => 'required|exists:program_studis,id',
            'lembaga_mitra' => 'required',
            'nama_kerjasama' => 'required',
            'bidang' => 'required',
            'tingkat' => 'required',
            'tgl_mulai' => 'required|date',
            'tgl_berakhir' => 'required|date|after_or_equal:tgl_mulai',
            'file_mou' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->all();

        if ($request->hasFile('file_mou')) {
            $data['file_mou'] = $request->file('file_mou')->store('mou', 'public');
        }

        KerjaSama::create($data);

        return redirect()->route('kerjasama.index', ['program_studi_id' => $request->program_studi_id])
            ->with('success', 'Kerja Sama berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KerjaSama $kerjasama)
    {
        $programstudi = $kerjasama->programStudi;
        return view('pages.kerjasama.edit', compact('kerjasama', 'programstudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KerjaSama $kerjasama)
    {
        $request->validate([
            'lembaga_mitra' => 'required',
            'nama_kerjasama' => 'required',
            'bidang' => 'required',
            'tingkat' => 'required',
            'tgl_mulai' => 'required|date',
            'tgl_berakhir' => 'required|date|after_or_equal:tgl_mulai',
            'file_mou' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->all();

        if ($request->hasFile('file_mou')) {
            if ($kerjasama->file_mou) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($kerjasama->file_mou);
            }
            $data['file_mou'] = $request->file('file_mou')->store('mou', 'public');
        }

        $kerjasama->update($data);

        return redirect()->route('kerjasama.index', ['program_studi_id' => $kerjasama->program_studi_id])
            ->with('success', 'Kerja Sama berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KerjaSama $kerjasama)
    {
        if ($kerjasama->file_mou) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($kerjasama->file_mou);
        }
        $kerjasama->delete();

        return redirect()->back()->with('success', 'Kerja Sama berhasil dihapus.');
    }
}
