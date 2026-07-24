<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RepuestoRequest extends FormRequest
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
                'required',
                'exists:categorias,id'
            ],

            'nombre' => [
                'required',
                'string',
                'max:100'
            ],

            'descripcion' => [
                'required',
                'string',
                'max:255'
            ],

            'precio_venta' => [
                'required',
                'numeric',
                'min:0'
            ],

            'stock' => [
                'required',
                'integer',
                'min:0'
            ],

            'modelo' => [
                'required',
                'string',
                'max:100'
            ],

            'precio_compra' => [
                'required',
                'numeric',
                'min:0'
            ],

            'unidad_medida' => [
                'required',
                'string',
                'max:50'
            ],

            'marca' => [
                'required',
                'string',
                'max:100'
            ],

            'codigo' => [
                'required',
                'string',
                'max:50',
                'unique:repuestos,codigo'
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
            'categoria_id.exists' => 'La categoría seleccionada no existe.',

            'nombre.required' => 'El nombre del repuesto es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',

            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no puede superar los 255 caracteres.',

            'precio_venta.required' => 'El precio de venta es obligatorio.',
            'precio_venta.numeric' => 'El precio de venta debe ser un número.',
            'precio_venta.min' => 'El precio de venta no puede ser negativo.',

            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',

            'modelo.required' => 'El modelo es obligatorio.',
            'modelo.string' => 'El modelo debe ser texto.',
            'modelo.max' => 'El modelo no puede superar los 100 caracteres.',

            'precio_compra.required' => 'El precio de compra es obligatorio.',
            'precio_compra.numeric' => 'El precio de compra debe ser un número.',
            'precio_compra.min' => 'El precio de compra no puede ser negativo.',

            'unidad_medida.required' => 'La unidad de medida es obligatoria.',
            'unidad_medida.string' => 'La unidad de medida debe ser texto.',
            'unidad_medida.max' => 'La unidad de medida no puede superar los 50 caracteres.',

            'marca.required' => 'La marca es obligatoria.',
            'marca.string' => 'La marca debe ser texto.',
            'marca.max' => 'La marca no puede superar los 100 caracteres.',

            'codigo.required' => 'El código es obligatorio.',
            'codigo.string' => 'El código debe ser texto.',
            'codigo.max' => 'El código no puede superar los 50 caracteres.',
            'codigo.unique' => 'El código del repuesto ya existe.'

        ];
    }
}