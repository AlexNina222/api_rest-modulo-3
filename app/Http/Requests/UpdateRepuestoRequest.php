<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRepuestoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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

            'categoria_id' => [
                'sometimes',
                'required',
                'exists:categorias,id'
            ],

            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:100'
            ],

            'descripcion' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'precio_venta' => [
                'sometimes',
                'required',
                'numeric',
                'min:0'
            ],

            'stock' => [
                'sometimes',
                'required',
                'integer',
                'min:0'
            ],

            'modelo' => [
                'sometimes',
                'required',
                'string',
                'max:100'
            ],

            'precio_compra' => [
                'sometimes',
                'required',
                'numeric',
                'min:0'
            ],

            'unidad_medida' => [
                'sometimes',
                'required',
                'string',
                'max:50'
            ],

            'marca' => [
                'sometimes',
                'required',
                'string',
                'max:100'
            ],

            'codigo' => [

                'sometimes',
                'required',
                'string',
                'max:50',

                Rule::unique('repuestos', 'codigo')
                    ->ignore($this->route('repuesto'))

            ],

            'estado' => [
                'sometimes',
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

            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría no existe.',

            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre solo permite 100 caracteres.',

            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción solo permite 255 caracteres.',

            'precio_venta.required' => 'El precio de venta es obligatorio.',
            'precio_venta.numeric' => 'El precio de venta debe ser numérico.',
            'precio_venta.min' => 'El precio de venta no puede ser negativo.',

            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',

            'modelo.required' => 'El modelo es obligatorio.',

            'precio_compra.required' => 'El precio de compra es obligatorio.',
            'precio_compra.numeric' => 'El precio de compra debe ser numérico.',
            'precio_compra.min' => 'El precio de compra no puede ser negativo.',

            'unidad_medida.required' => 'La unidad de medida es obligatoria.',

            'marca.required' => 'La marca es obligatoria.',

            'codigo.required' => 'El código es obligatorio.',
            'codigo.unique' => 'El código ya está registrado.',

            'estado.required' => 'El estado es obligatorio.',
            'estado.boolean' => 'El estado debe ser verdadero o falso.'

        ];
    }
}