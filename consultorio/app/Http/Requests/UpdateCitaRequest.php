<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCitaRequest extends FormRequest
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
            'fecha_reservacion' => 'nullable|date',
            'fecha_creacion' => 'nullable|date',
            'medicos_id' => 'sometimes|required|integer|exists:medicos,id',
            'clientes_id' => 'sometimes|required|integer|exists:clientes,id',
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
