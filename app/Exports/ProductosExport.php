<?php

namespace App\Exports;

use App\Models\Producto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductosExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Producto::with('categoria')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nombre', 'Categoria', 'Precio', 'Stock'];
    }

    public function map($producto): array
    {
        return [
            $producto->id,
            $producto->nombre,
            $producto->categoria->nombre ?? 'Sin categoria',
            $producto->precio,
            $producto->stock,
        ];
    }
}