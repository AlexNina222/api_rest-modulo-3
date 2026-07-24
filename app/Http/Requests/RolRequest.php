<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class RolRequest extends FormRequest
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
                'max:100'
            ]



        ];
    }


    public function messages(): array
    {
        return [


            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.regex' => 'La descripción solo puede contener letras y espacios.',
            'descripcion.max' => 'La descripcion solo permite 100 caracteres'



        ];
    }



    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'mensaje' => 'Error de validación.',
            'errores' => $validator->errors()
        ], 422));
    }


    
}
