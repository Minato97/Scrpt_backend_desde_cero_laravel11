<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'nombres' => 'nullable|string|max:45',
            'apellido_paterno' => 'nullable|string|max:45',
            'apellido_materno' => 'nullable|string|max:45',
            'password' => 'nullable|string|max:80',
            'email' => 'nullable|string|max:45',
            'foto' => 'nullable|string|max:45',
            'roles_id' => 'sometimes|required|integer|exists:roles,id',
            'estatus_id' => 'sometimes|required|integer|exists:estatus,id'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [];
    }
}
