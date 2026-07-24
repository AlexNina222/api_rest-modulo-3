<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class VentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'cliente_id' => [
                'required',
                'exists:clientes,id'
            ],

            'usuario_id' => [
                'required',
                'exists:usuarios,id'
            ],

            'metodo_pago' => [
                'required',
                'string',
                'max:50'
            ],

            'fecha' => [
                'required',
                'date'
            ],

            'observacion' => [
                'nullable',
                'string',
                'max:255'
            ],

            'detalle' => [
                'required',
                'array',
                'min:1'
            ],

            'detalle.*.repuesto_id' => [
                'required',
                'exists:repuestos,id'
            ],

            'detalle.*.cantidad' => [
                'required',
                'integer',
                'min:1'
            ],

            'detalle.*.precio_unitario' => [
                'required',
                'numeric',
                'min:0'
            ],

            'detalle.*.descuento' => [
                'nullable',
                'numeric',
                'min:0'
            ]

        ];
    }

    public function messages(): array
    {
        return [

            'cliente_id.required' => 'El cliente es obligatorio.',
            'cliente_id.exists' => 'El cliente no existe.',

            'usuario_id.required' => 'El usuario es obligatorio.',
            'usuario_id.exists' => 'El usuario no existe.',

            'metodo_pago.required' => 'El método de pago es obligatorio.',

            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha no es válida.',

            'detalle.required' => 'Debe agregar al menos un repuesto.',
            'detalle.array' => 'El detalle debe enviarse como un arreglo.',
            'detalle.min' => 'Debe agregar al menos un detalle.',

            'detalle.*.repuesto_id.required' => 'El repuesto es obligatorio.',
            'detalle.*.repuesto_id.exists' => 'El repuesto no existe.',

            'detalle.*.cantidad.required' => 'La cantidad es obligatoria.',
            'detalle.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
            'detalle.*.cantidad.min' => 'La cantidad debe ser mayor a cero.',

            'detalle.*.precio_unitario.required' => 'El precio unitario es obligatorio.',
            'detalle.*.precio_unitario.numeric' => 'El precio unitario debe ser numérico.',

            'detalle.*.descuento.numeric' => 'El descuento debe ser numérico.'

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