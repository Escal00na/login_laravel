<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
{
    return [
        'id' => $this->id,
        'nombre' => $this->nombre,
        'precio' => number_format($this->precio, 2),
        'stock' => $this->stock,
        'descripcion' => $this->descripcion,
        'imagen' => $this->imagen ? asset('storage/'.$this->imagen) : null,
        'creado_el' => $this->created_at->format('d/m/Y'),
    ];
}
}
