<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $user = $this->route('user');
        $userId = is_object($user) ? $user->id : $user;

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => ($this->isMethod('POST') ? 'required' : 'nullable') . '|string|min:8|confirmed',
            'nup_nip' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'nup_nip')->ignore($userId)->where(function ($query) {
                    return $query->whereNotNull('nup_nip')->where('nup_nip', '!=', '-');
                }),
            ],
            'role' => 'required|string',
            'is_aktive' => 'required|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah terdaftar / sudah digunakan.',
            'email' => ':attribute harus berupa alamat email yang valid.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'boolean' => ':attribute harus berupa pilihan yang valid.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Nama Lengkap',
            'email' => 'Email',
            'password' => 'Password',
            'password_confirmation' => 'Konfirmasi Password',
            'nup_nip' => 'NUP/NIP',
            'role' => 'Role Akses',
            'is_aktive' => 'Status',
        ];
    }
}
