<?php

namespace App\Http\Controllers;

use App\Models\Postulante;
use Illuminate\Http\Request;

class PostulanteController extends Controller
{

    /**
     * Mostrar postulaciones en el panel admin
     */
    public function index()
    {
        $postulantes = Postulante::latest()->get();

        return view('postulantes.index', compact('postulantes'));
    }


    /**
     * Mostrar formulario público de postulación
     */
    public function create()
    {
        return view('postulantes.create');
    }


    /**
     * Guardar postulación en la base de datos
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'nombre'   => 'required|string|min:3|max:255',
            'email'    => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'mensaje'  => 'nullable|string|max:1000',
            'cv'       => 'nullable|file|mimes:pdf|max:2048'
        ], [
            'cv.mimes' => 'El CV debe ser un archivo PDF.',
            'cv.max'   => 'El CV no debe superar 2MB.'
        ]);


        $cvPath = null;

        if ($request->hasFile('cv')) {

            $cvPath = $request->file('cv')->store('cvs', 'public');

        }


        Postulante::create([
            'nombre'   => $validated['nombre'],
            'email'    => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
            'mensaje'  => $validated['mensaje'] ?? null,
            'cv'       => $cvPath
        ]);


        return back()->with('success', 'Postulación enviada correctamente');

    }

}