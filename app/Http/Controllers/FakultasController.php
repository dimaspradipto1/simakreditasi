<?php
 
 namespace App\Http\Controllers;
 
 use App\Models\Fakultas;
 use App\Http\Requests\FakultasRequest;
 use App\DataTables\FakultasDataTable;
 use Illuminate\Http\Request;
 use RealRashid\SweetAlert\Facades\Alert;
 
 class FakultasController extends Controller
 {
     /**
      * Display a listing of the resource.
      */
     public function index(FakultasDataTable $dataTable)
     {
         return $dataTable->render('pages.fakultas.index');
     }
 
     /**
      * Show the form for creating a new resource.
      */
     public function create()
     {
         return view('pages.fakultas.create');
     }
 
     /**
      * Store a newly created resource in storage.
      */
     public function store(FakultasRequest $request)
     {
         Fakultas::create($request->validated());
         Alert::success('Data Fakultas Berhasil Ditambahkan', 'Success')
            ->autoClose(4000)
            ->toHtml()
            ->toToast();
         return redirect()->route('fakultas.index');
     }
 
     /**
      * Display the specified resource.
      */
     public function show(Fakultas $fakulta)
     {
         return abort(404);
     }
 
     /**
      * Show the form for editing the specified resource.
      */
     public function edit(Fakultas $fakulta)
     {
         return view('pages.fakultas.edit', ['fakultas' => $fakulta]);
     }
 
     /**
      * Update the specified resource in storage.
      */
     public function update(FakultasRequest $request, Fakultas $fakulta)
     {
         $fakulta->update($request->validated());
         Alert::success('Data Fakultas Berhasil Diperbarui', 'Success')
            ->autoClose(4000)
            ->toHtml()
            ->toToast();
         return redirect()->route('fakultas.index');
     }
 
     /**
      * Remove the specified resource from storage.
      */
     public function destroy(Fakultas $fakulta)
     {
         $fakulta->delete();
         Alert::success('Data Fakultas Berhasil Dihapus', 'Success')
            ->autoClose(4000)
            ->toHtml()
            ->toToast();
         return redirect()->route('fakultas.index');
     }
 }
