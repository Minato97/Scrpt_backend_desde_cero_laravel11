<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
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
            'genero' => 'nullable|string|max:45',
            'edad' => 'nullable|integer',
            'telefono' => 'nullable|string|max:-1',
            'email' => 'nullable|string|max:45|unique:clientes,email'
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
