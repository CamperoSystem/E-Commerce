<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // 📋 Listar todos los productos (API)
    public function index()
    {
        $productos = Producto::all();

        // Agregar URL pública a cada imagen
        $productos->transform(function ($p) {
            $p->imagen_url = $p->imagen ? asset('storage/' . $p->imagen) : asset('images/no-image.png');
            return $p;
        });

        return response()->json($productos);
    }

    // 🔎 Buscar productos (AJAX)
   public function buscar(Request $request)
{
    $query = $request->query('query', '');
    $productos = Producto::where('nombre', 'like', "%$query%")
                         ->orWhere('descripcion', 'like', "%$query%")
                         ->take(5)
                         ->get()
                         ->map(function($p){
                             return [
                                 'id' => $p->id,
                                 'nombre' => $p->nombre,
                                 'precio' => number_format($p->precio, 2),
                                 'imagen_url' => $p->imagen ? asset('storage/productos/' . $p->imagen) : asset('images/no-image.png')
                             ];
                         });
    return response()->json($productos);
}

    // 🐶 Filtrar por tipo de animal
    public function filtrarPorTipo($tipo)
    {
        // Normalizamos el tipo a minúsculas
        $tipoNormalized = strtolower(trim($tipo));

        // Buscamos coincidencias sin importar mayúsculas/minúsculas
        $productos = Producto::whereRaw('LOWER(tipo_animal) LIKE ?', ["%{$tipoNormalized}%"])->get();

        // Aseguramos URLs correctas
        $productos->transform(function ($p) {
            $p->imagen_url = $p->imagen ? asset('storage/' . $p->imagen) : asset('images/no-image.png');
            return $p;
        });

        return view('home', compact('productos', 'tipoNormalized'));
    }

    // 👁 Mostrar detalle del producto
    public function show($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->imagen_url = $producto->imagen ? asset('storage/' . $producto->imagen) : asset('images/no-image.png');

        return view('producto', compact('producto'));
    }

    // 🧩 Crear producto
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'tipo_animal' => 'required|string',
            'imagen' => 'nullable|image',
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($data);

        return response()->json($producto, 201);
    }

    // ✏️ Actualizar producto
    public function update(Request $request, Producto $producto)
    {
        $producto->update($request->all());
        return response()->json($producto);
    }

    // 🗑️ Eliminar producto
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return response()->noContent();
    }
}
