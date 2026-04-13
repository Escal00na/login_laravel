<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre'      => 'required|string|max:100|unique:productos,nombre',
            'precio'      => 'required|numeric|min:0.01',
            'stock'       => 'required|integer|min:0',
            'descripcion' => 'nullable|string|max:500',
            'categoria_id'=> 'required|exists:categorias,id',
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.unique'   => 'Ya existe un producto con ese nombre.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric'  => 'El precio debe ser un número.',
            'precio.min'      => 'El precio debe ser mayor a cero.',
            'stock.required'  => 'El stock es obligatorio.',
        ];
    }
}