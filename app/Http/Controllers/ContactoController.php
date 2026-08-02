<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    /**
     * Muestra el formulario de contacto vacío.
     * Se conecta a la ruta GET /contacto
     */
    public function create()
    {
        return view('contacto.create');
    }

    /**
     * Procesa el envío del formulario de contacto.
     * Se conecta a la ruta POST /contacto
     */
    public function store(Request $request)
    {
        // 1. VALIDACIÓN: antes de confiar en los datos que envió el
        //    usuario, los validamos. Si algo no cumple la regla,
        //    Laravel automáticamente redirige de vuelta al formulario
        //    con los errores (esto lo veremos reflejado en la vista).
        $datosValidados = $request->validate([
            'nombre'  => 'required|string|max:100',
            'email'   => 'required|email',
            'mensaje' => 'required|string|max:500',
            'lugar_interes' => 'nullable|string|max:100',
        ]);

        // 2. Guardamos los datos en el log de Laravel (archivo storage/logs/laravel.log)
        // para probar que se halla guardado correctamente.
        \Illuminate\Support\Facades\Log::info('Nuevo contacto recibido', $datosValidados);

        // 3. Redirigimos de vuelta con un mensaje de éxito ("flash message":
        //    un dato que vive solo hasta la siguiente petición).
        return redirect()->route('contacto.create')
            ->with('exito', '¡Gracias ' . $datosValidados['nombre'] . '! Hemos recibido tu mensaje.');
    }
}