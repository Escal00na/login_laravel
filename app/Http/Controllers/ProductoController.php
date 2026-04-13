<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Requests\ProductoRequest;
use App\Models\Categoria;
use Illuminate\Support\Facades\Storage;
use App\Mail\StockBajoMail;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ProductosExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductoController extends Controller
{
   public function index(Request $request)
{
    $search = $request->input('search');

    $productos = Producto::with('categoria')
        ->when($search, function ($query, $search) {
            return $query->search($search);
        })
        ->paginate(10);

    return view('productos.index', compact('productos', 'search'));
}

    public function create()
    {
        $categorias = Categoria::all();
        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'nombre'  => 'required|string|max:100',
            'precio'  => 'required|numeric|min:0',
            'stock'   => 'required|integer|min:0',
            'descripcion' => 'nullable|string|max:500',
            'categoria_id' => 'required',
            'imagen'  => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ]);

    $data = $request->except('imagen');

    if ($request->hasFile('imagen')) {
        $data['imagen'] = $request->file('imagen')
                                 ->store('productos', 'public');
    }

    Producto::create($data);

    return redirect()->route('productos.index')
        ->with('success', 'Producto creado correctamente.');
    }

   public function update(Request $request, Producto $producto)
{
    $request->validate([
        'nombre'  => 'required|string|max:100',
        'precio'  => 'required|numeric|min:0',
        'stock'   => 'required|integer|min:0',
        'descripcion' => 'nullable|string|max:500',
        'imagen' => 'nullable|image|mimes:jpg,png,webp|max:2048',
    ]);

    $data = $request->except('imagen');

    if ($request->hasFile('imagen')) {
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }
        $data['imagen'] = $request->file('imagen')->store('productos', 'public');
    }

    $producto->update($data);

    if ($producto->fresh()->stock < 5) {
        Mail::to('admin@uptex.edu.mx')->send(new StockBajoMail($producto));
    }

    return redirect()->route('productos.index')
        ->with('success', 'Producto actualizado.');
}

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    public function exportPdf()
    {
        $productos = Producto::with('categoria')->get();

        $pdf = Pdf::loadView('reportes.productos-pdf', compact('productos'));

        return $pdf->download('productos-' . now()->format('Ymd') . '.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new ProductosExport, 'productos-' . now()->format('Ymd') . '.xlsx');
    }
}