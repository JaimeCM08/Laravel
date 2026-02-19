<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Productos::orderByDesc('id')->paginate(10);
        return view('Productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ficha_pdf' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $data = $request->only(['nombre', 'descripcion', 'precio', 'stock']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('productos/fotos', 'public');
        }

        if ($request->hasFile('ficha_pdf')) {
            $data['ficha_pdf'] = $request->file('ficha_pdf')->store('productos/fichas', 'public');
        }

        Productos::create($data);

        return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Productos $producto)
    {
        return view('Productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Productos $producto)
    {
        return view('Productos.edit', compact('producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Productos $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ficha_pdf' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $data = $request->only(['nombre', 'descripcion', 'precio', 'stock']);

        if ($request->hasFile('foto')) {
            if ($producto->foto) {
                Storage::disk('public')->delete($producto->foto);
            }

            $data['foto'] = $request->file('foto')->store('productos/fotos', 'public');
        }

        if ($request->hasFile('ficha_pdf')) {
            if ($producto->ficha_pdf) {
                Storage::disk('public')->delete($producto->ficha_pdf);
            }

            $data['ficha_pdf'] = $request->file('ficha_pdf')->store('productos/fichas', 'public');
        }

        $producto->update($data);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Productos $producto)
    {
        if ($producto->foto) {
            Storage::disk('public')->delete($producto->foto);
        }

        if ($producto->ficha_pdf) {
            Storage::disk('public')->delete($producto->ficha_pdf);
        }

        $producto->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente.');
    }
}
