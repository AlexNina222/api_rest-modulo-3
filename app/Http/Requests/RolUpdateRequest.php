<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class RolUpdateRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

    
    public function rules(): array
    {
        return [

            'descripcion' => [
                'required',
                'regex:/^[\pL\s]+$/u',
                'max:100',
                Rule::unique('roles', 'descripcion')->ignore($this->route('id'))
            ],

            'estado' => [
                'required',
                'boolean'
            ]

        ];
    }

    
    public function messages(): array
    {
        return [

            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.regex' => 'La descripción solo puede contener letras y espacios.',
            'descripcion.max' => 'La descripción solo permite 100 caracteres.',
            'descripcion.unique' => 'La descripción ya está registrada.',

            'estado.required' => 'El estado es obligatorio.',
            'estado.boolean' => 'El estado solo puede ser 0 o 1.'

        ];
    }

    /**
     * Respuesta personalizada cuando falla la validación.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'mensaje' => 'Error de validación.',
                'errores' => $validator->errors()
            ], 422)
        );
    }
}