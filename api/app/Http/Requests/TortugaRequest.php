<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TortugaRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => 'required',
            'color_antifaz' => 'required|string',
            'edad' => 'required|integer',
            'arma_id' => 'exists:armas,id|nullable'
        ];
    }   

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es requerido',
            'exists' => 'El campo :attribute no existe'
        ];
    }
}
