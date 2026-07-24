<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UsuarioRequest extends FormRequest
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
                'unique:usuarios,correo'
            ],

            // Contraseña
            'contraseña' => [
                'required',
                'min:8',
                'regex:/[A-Z]/',      // una mayúscula
                'regex:/[0-9]/',      //  un número
                'regex:/[@$!%*#?&]/'  //  un símbolo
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
            'correo.email' => 'Debe ingresar un correo válido.',
            'correo.unique' => 'El correo ya está registrado.',

            // contraseña
            'contraseña.required' => 'La contraseña es obligatoria.',
            'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contraseña.regex' => 'La contraseña debe contener al menos una letra mayúscula, un número y un símbolo.'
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
