<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgramStudiRequest extends FormRequest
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
        $id = $this->route('programstudi');

        return [
            'fakultas_id' => 'required|exists:fakultas,id',
            'prodi_feeder' => 'nullable|string|max:255',
            'kode_prodi' => 'required|unique:program_studis,kode_prodi,' . $id,
            'nama_prodi' => 'required|string|max:255',
            'nama_singkat' => 'nullable|string|max:50',
            'tingkat_pendidikan' => 'required|string',
            'kelompok_prodi' => 'required|string',
            'kebutuhan_lulusan' => 'required|string',
            'bulan_terima_mhs' => 'nullable|string',
            'tahun_terima_mhs' => 'nullable|numeric|min:1900|max:2100',
            'status' => 'required|boolean',
            'akreditasi_badan' => 'nullable|string|max:255',
            'akreditasi_peringkat' => 'nullable|string|max:100',
            'akreditasi_no_sk' => 'nullable|string|max:255',
            'akreditasi_masa_berlaku' => 'nullable|string|max:100',
            'akreditasi_tgl_sk' => 'nullable|date',
            'pendirian_no_sk' => 'nullable|string|max:255',
            'pendirian_tgl_sk' => 'nullable|date',
            'pendirian_penandatangan' => 'nullable|string|max:255',
            'pendirian_tgl' => 'nullable|date',
            'pendirian_url_sk' => 'nullable|url|max:255',
            'pendirian_file_sk' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:5120',
            'alamat' => 'nullable|string',
            'kodepos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:20',
            'fax' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah terdaftar.',
            'exists' => ':attribute tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'date' => ':attribute harus berupa tanggal.',
            'url' => ':attribute harus berupa URL yang valid.',
            'email' => ':attribute harus berupa alamat email yang valid.',
            'mimes' => 'Format file tidak valid. Gunakan format yang ditentukan.',
        ];
    }

    public function attributes(): array
    {
        return [
            'fakultas_id' => 'Fakultas',
            'kode_prodi' => 'Kode Program Studi',
            'nama_prodi' => 'Nama Program Studi',
            'tingkat_pendidikan' => 'Program Pendidikan',
            'kelompok_prodi' => 'Kelompok Prodi',
            'kebutuhan_lulusan' => 'Kebutuhan Lulusan',
            'status' => 'Status',
            'pendirian_file_sk' => 'File SK Pendirian',
        ];
    }
}
