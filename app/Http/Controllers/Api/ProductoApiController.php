<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Resources\ProductoResource;

class ProductoApiController extends Controller
{
    // GET /api/productos
    public function index()
    {
        return ProductoResource::collection(
            Producto::paginate(10)
        );
    }

    // GET /api/productos/{id}
    public function show(Producto $producto)
    {
        return new ProductoResource($producto);
    }

    // POST /api/productos
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric',
            'stock'  => 'required|integer',
        ]);

        $producto = Producto::create($request->all());

        return new ProductoResource($producto);
    }

    // PUT /api/productos/{id}
    public function update(Request $request, Producto $producto)
    {
        $producto->update($request->all());

        return new ProductoResource($producto);
    }

    // DELETE /api/productos/{id}
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return response()->json([
            'message' => 'Producto eliminado.'
        ]);
    }
}