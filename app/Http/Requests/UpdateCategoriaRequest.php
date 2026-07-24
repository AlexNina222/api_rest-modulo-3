<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriaRequest extends FormRequest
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
        // Se obtiene el ID recibido desde la ruta para ignorar la regla unique al actualizar
        $id = $this->route('id') ?? $this->route('categoria');

        return [

            'nombre' => [
                'required',
                'string',
                'max:100',
                'unique:categorias,nombre,' . $id
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:255'
            ]

        ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [

            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique' => 'El nombre de la categoría ya está en uso por otro registro.',

            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no puede superar los 255 caracteres.'

        ];
    }
}