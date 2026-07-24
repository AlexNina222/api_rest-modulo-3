<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class RolUsuarioUpdateRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación.
     */
    public function rules(): array
    {
        return [

            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id'
            ],

            'rol_id' => [
                'required',
                'integer',
                'exists:roles,id',
                Rule::unique('rol_usuario')
                    ->where(function ($query) {
                        return $query->where('usuario_id', $this->usuario_id);
                    })
                    ->ignore($this->route('id'))
            ],

            'estado' => [
                'required',
                'boolean'
            ]

        ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [

            // usuario
            'usuario_id.required' => 'El usuario es obligatorio.',
            'usuario_id.integer' => 'El ID del usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            // rol
            'rol_id.required' => 'El rol es obligatorio.',
            'rol_id.integer' => 'El ID del rol debe ser un número entero.',
            'rol_id.exists' => 'El rol seleccionado no existe.',
            'rol_id.unique' => 'Este usuario ya tiene asignado ese rol.',

            // estado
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