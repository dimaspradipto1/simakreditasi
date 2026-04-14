<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\DataTables\ProgramStudiDataTable;
use App\Http\Requests\ProgramStudiRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class ProgramStudiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProgramStudiDataTable $dataTable)
    {
        return $dataTable->render('pages.programstudi.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fakultas = Fakultas::where('is_active', 1)->get();
        return view('pages.programstudi.create', compact('fakultas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProgramStudiRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('pendirian_file_sk')) {
            $data['pendirian_file_sk'] = $request->file('pendirian_file_sk')->store('program_studi/sk_pendirian', 'public');
        }

        ProgramStudi::create($data);

        Alert::success('Berhasil', 'Data Program Studi berhasil ditambahkan')
            ->autoclose(2000)
            ->toToast();
        return redirect()->route('programstudi.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProgramStudi $programstudi)
    {
        return view('pages.programstudi.show', compact('programstudi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $programstudi = ProgramStudi::findOrFail($id);
        $fakultas = Fakultas::where('is_active', 1)->get();
        return view('pages.programstudi.edit', compact('programstudi', 'fakultas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProgramStudiRequest $request, $id)
    {
        $programstudi = ProgramStudi::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('pendirian_file_sk')) {
            if ($programstudi->pendirian_file_sk) {
                Storage::disk('public')->delete($programstudi->pendirian_file_sk);
            }
            $data['pendirian_file_sk'] = $request->file('pendirian_file_sk')->store('program_studi/sk_pendirian', 'public');
        }

        $programstudi->update($data);

        Alert::success('Berhasil', 'Data Program Studi berhasil diperbarui')
            ->autoClose(4000)
            ->toToast();
        return redirect()->route('programstudi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $programstudi = ProgramStudi::findOrFail($id);
        if ($programstudi->pendirian_file_sk) {
            Storage::disk('public')->delete($programstudi->pendirian_file_sk);
        }
        if ($programstudi->logo) {
            Storage::disk('public')->delete($programstudi->logo);
        }
        $programstudi->delete();

        Alert::success('Berhasil', 'Data Program Studi berhasil dihapus');
        return redirect()->route('programstudi.index');
    }

    public function updateLogo(Request $request, $id)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $programstudi = ProgramStudi::findOrFail($id);

        if ($request->hasFile('logo')) {
            if ($programstudi->logo) {
                Storage::disk('public')->delete($programstudi->logo);
            }
            $path = $request->file('logo')->store('program_studi/logos', 'public');
            $programstudi->update(['logo' => $path]);
        }

        Alert::success('Berhasil', 'Logo Program Studi berhasil diperbarui')
            ->autoClose(4000)
            ->toToast();
        return back();
    }
}
