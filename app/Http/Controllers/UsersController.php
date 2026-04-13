<?php
 
 namespace App\Http\Controllers;
 
 use App\DataTables\UsersDataTable;
 use App\Http\Requests\UserRequest;
 use App\Models\User;
 use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Hash;
 use RealRashid\SweetAlert\Facades\Alert;
 
 class UsersController extends Controller
 {
     /**
      * Display a listing of the resource.
      */
     public function index(UsersDataTable $dataTable)
     {
         return $dataTable->render('pages.users.index');
     }
 
     /**
      * Show the form for creating a new resource.
      */
     public function create()
     {
         return view('pages.users.create');
     }
 
     /**
      * Store a newly created resource in storage.
      */
     public function store(UserRequest $request)
     {
         User::create([
             'name' => $request->name,
             'email' => $request->email,
             'password' => Hash::make($request->password),
             'nup_nip' => $request->nup_nip,
             'role' => $request->role,
             'is_aktive' => $request->is_aktive,
         ]);
 
         Alert::success('User Berhasil Ditambahkan', 'Success')
            ->autoClose(4000)
            ->toToast();
 
         return redirect()->route('users.index');
     }
 
     /**
      * Display the specified resource.
      */
     public function show(string $id)
     {
         return abort(404);
     }
 
     /**
      * Show the form for editing the specified resource.
      */
     public function edit(string $id)
     {
         $user = User::findOrFail($id);
         return view('pages.users.edit', compact('user'));
     }
 
     /**
      * Update the specified resource in storage.
      */
     public function update(UserRequest $request, string $id)
     {
         $user = User::findOrFail($id);
 
         $data = [
             'name' => $request->name,
             'email' => $request->email,
             'nup_nip' => $request->nup_nip,
             'role' => $request->role,
             'is_aktive' => $request->is_aktive,
         ];
 
         if ($request->filled('password')) {
             $data['password'] = Hash::make($request->password);
         }
 
         $user->update($data);
 
         Alert::success('User Berhasil Diperbarui', 'Success')
            ->autoClose(4000)
            ->toToast();
 
         return redirect()->route('users.index');
     }
 
     /**
      * Remove the specified resource from storage.
      */
     public function destroy(string $id)
     {
         $user = User::findOrFail($id);
         $user->delete();
 
         Alert::success('User Berhasil Dihapus', 'Success')
            ->autoClose(4000)
            ->toToast();
 
         return redirect()->route('users.index');
     }
 
     /**
      * Update the user's password.
      */
     public function updatePassword(Request $request, string $id)
     {
         $request->validate([
             'password' => 'required|string|min:8|confirmed',
         ]);
 
         $user = User::findOrFail($id);
         $user->update([
             'password' => Hash::make($request->password),
         ]);
 
         Alert::success('Password User Berhasil Diperbarui', 'Success')
            ->autoClose(4000)
            ->toToast();
 
         return redirect()->route('users.index');
     }
 }
