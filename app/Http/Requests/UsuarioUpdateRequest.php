<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UsuarioUpdateRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }

    
    public function rules(): array
    {
        return [

            // nombres
            'nombres' => [
                'required',
                'regex:/^[\pL\s]+$/u',
                'max:100'
            ],

            // apellidos
            'apellidos' => [
                'required',
                'regex:/^[\pL\s]+$/u',
                'max:100'
            ],

            // correo
            'correo' => [
                'required',
                'email',
                Rule::unique('usuarios', 'correo')->ignore($this->route('id'))
            ],

            // contraseña
            'contraseña' => [
                'required',
                'min:8',
                'regex:/[A-Z]/',      // Una mayúscula
                'regex:/[0-9]/',      // Un número
                'regex:/[@$!%*#?&]/'  // Un símbolo
            ],

            // estado
            'estado' => [
                'required',
                'boolean'
            ]

        ];
    }

    
    public function messages(): array
    {
        return [

            // nombres
            'nombres.required' => 'El nombre es obligatorio.',
            'nombres.regex' => 'El nombre solo puede contener letras y espacios.',
            'nombres.max' => 'El nombre solo permite 100 caracteres.',

            // apellidos
            'apellidos.required' => 'El apellido es obligatorio.',
            'apellidos.regex' => 'El apellido solo puede contener letras y espacios.',
            'apellidos.max' => 'El apellido solo permite 100 caracteres.',

            // correo
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'Ingrese un correo válido.',
            'correo.unique' => 'El correo ya está registrado.',

            // contraseña
            'contraseña.required' => 'La contraseña es obligatoria.',
            'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contraseña.regex' => 'La contraseña debe contener una mayúscula, un número y un símbolo.',

            // estado
            'estado.required' => 'El estado es obligatorio.',
            'estado.boolean' => 'El estado solo puede ser 0 o 1.'

        ];
    }

    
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