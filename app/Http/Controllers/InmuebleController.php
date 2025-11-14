<?php

namespace App\Http\Controllers;

use App\Models\Inmueble;
use Illuminate\Http\Request;

class InmuebleController extends Controller
{
    /**
     * Mostrar listado de inmuebles
     */
    public function index()
    {
        // Obtiene todos los inmuebles desde la base de datos
        $inmuebles = Inmueble::all();

        // Envía los datos a la vista
        return view('inmuebles.index', compact('inmuebles'));
    }

    /**
     * Mostrar formulario para crear un nuevo inmueble
     */
    public function create()
    {
        return view('inmuebles.create');
    }

    /**
     * Guardar un nuevo inmueble en la base de datos
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'direccion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'tipo' => 'required|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Si hay imagen, la guardamos en storage/app/public/imagenes
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('imagenes', 'public');
        }

        // Crear el registro en la base de datos
        Inmueble::create($data);

        // Redirigir con mensaje de éxito
        return redirect()->route('inmuebles.index')
                         ->with('success', 'Inmueble creado correctamente.');
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Inmueble $inmueble)
    {
        return view('inmuebles.edit', compact('inmueble'));
    }

    /**
     * Actualizar inmueble existente
     */
    public function update(Request $request, Inmueble $inmueble)
    {
        // Validar datos
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'direccion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'tipo' => 'required|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Si hay una nueva imagen, reemplazar la anterior
        if ($request->hasFile('imagen')) {
            // Eliminar imagen vieja si existe
            if ($inmueble->imagen && file_exists(storage_path('app/public/' . $inmueble->imagen))) {
                unlink(storage_path('app/public/' . $inmueble->imagen));
            }

            // Guardar nueva imagen
            $data['imagen'] = $request->file('imagen')->store('imagenes', 'public');
        }

        // Actualizar el inmueble
        $inmueble->update($data);

        return redirect()->route('inmuebles.index')
                         ->with('success', 'Inmueble actualizado correctamente.');
    }

    /**
     * Eliminar inmueble
     */
    public function destroy(Inmueble $inmueble)
    {
        // Borrar imagen del servidor si existe
        if ($inmueble->imagen && file_exists(storage_path('app/public/' . $inmueble->imagen))) {
            unlink(storage_path('app/public/' . $inmueble->imagen));
        }

        // Eliminar registro
        $inmueble->delete();

        return redirect()->route('inmuebles.index')
                         ->with('success', 'Inmueble eliminado correctamente.');
    }
}