<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::where('estado', true)->get();

        $productos = Producto::with('categoria')
            ->when($request->categoria_id, function ($query, $categoriaId) {
                $query->where('categoria_id', $categoriaId);
            })
            ->latest()
            ->paginate(10);

        return view('admin.productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', true)->get();
        return view('admin.productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria_id'   => ['required', 'exists:categorias,id'],
            'nombre'         => ['required', 'string', 'max:150'],
            'descripcion'    => ['nullable', 'string', 'max:500'],
            'precio'         => ['required', 'numeric', 'min:0'],
            'imagen'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'disponible'     => ['required', 'boolean'],
            'controla_stock' => ['nullable', 'boolean'],
            'stock_actual'   => ['nullable', 'integer', 'min:0'],
            'stock_minimo'   => ['nullable', 'integer', 'min:0'],
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
        }

        $controlaStock = $request->boolean('controla_stock');

        Producto::create([
            'categoria_id'   => $request->categoria_id,
            'nombre'         => $request->nombre,
            'descripcion'    => $request->descripcion,
            'precio'         => $request->precio,
            'imagen'         => $imagenPath,
            'disponible'     => $request->disponible,
            'controla_stock' => $controlaStock,
            'stock_actual'   => $controlaStock ? ($request->stock_actual ?? 0) : 0,
            'stock_minimo'   => $controlaStock ? ($request->stock_minimo ?? 5) : 5,
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Plato / Producto agregado a la carta.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('estado', true)->get();
        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'categoria_id'   => ['required', 'exists:categorias,id'],
            'nombre'         => ['required', 'string', 'max:150'],
            'descripcion'    => ['nullable', 'string', 'max:500'],
            'precio'         => ['required', 'numeric', 'min:0'],
            'imagen'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'disponible'     => ['required', 'boolean'],
            'controla_stock' => ['nullable', 'boolean'],
            'stock_actual'   => ['nullable', 'integer', 'min:0'],
            'stock_minimo'   => ['nullable', 'integer', 'min:0'],
        ]);

        $controlaStock = $request->boolean('controla_stock');

        $data = [
            'categoria_id'   => $request->categoria_id,
            'nombre'         => $request->nombre,
            'descripcion'    => $request->descripcion,
            'precio'         => $request->precio,
            'disponible'     => $request->disponible,
            'controla_stock' => $controlaStock,
            'stock_actual'   => $controlaStock ? ($request->stock_actual ?? 0) : 0,
            'stock_minimo'   => $controlaStock ? ($request->stock_minimo ?? 5) : 5,
        ];

        if ($request->hasFile('imagen')) {
            if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Plato / Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto eliminado de la carta.');
    }
}
