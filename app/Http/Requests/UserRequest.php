<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
        $userId = $this->route('user'); // 'user' is the parameter name from Route::resource

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . ($userId ?: 'NULL'),
            'password' => ($this->isMethod('POST') ? 'required' : 'nullable') . '|string|min:8|confirmed',
            'nup_nip' => 'nullable|string|max:50',
            'role' => 'required|string',
            'is_aktive' => 'required|boolean',
        ];
    }
}
