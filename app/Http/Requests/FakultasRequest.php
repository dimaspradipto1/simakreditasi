<?php
 
 namespace App\Http\Requests;
 
 use Illuminate\Foundation\Http\FormRequest;
 
 class FakultasRequest extends FormRequest
 {
     /**
      * Determine if the user is authorized to make this request.
      */
     public function authorize(): bool
     {
         return true;
     }
 
     /**
      * Get the validation rules that apply to the request.
      *
      * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
      */
     public function rules(): array
     {
         return [
             'jenis_fakultas' => 'required|in:Fakultas,Jurusan',
             'kode_fakultas' => 'required|string|max:255',
             'nama_fakultas' => 'required|string|max:255',
             'nama_singkat' => 'required|string|max:255',
             'alamat' => 'nullable|string',
             'kodepos' => 'nullable|string|max:10',
             'telpon' => 'nullable|string|max:20',
             'fax' => 'nullable|string|max:20',
             'email' => 'nullable|email|max:255',
             'website' => 'nullable|string|max:255',
             'is_active' => 'boolean',
         ];
     }
 }
