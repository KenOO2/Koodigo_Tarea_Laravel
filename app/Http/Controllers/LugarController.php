<?php

namespace App\Http\Controllers;

use App\Models\Lugar;
use Illuminate\Http\Request;

class LugarController extends Controller
{
    /**
     * Muestra el listado completo de lugares turísticos.
     * Se conecta a la ruta GET /lugares
     */
    public function index()
    {
        // 1. Le pedimos los datos al Modelo (no sabemos ni nos importa
        //    aquí que internamente sea un archivo JSON: solo pedimos "todos").
        $lugares = Lugar::todos();

        // 2. Le entregamos esos datos a la Vista.
        return view('lugares.index', [
            'lugares' => $lugares,
        ]);
    }

    /**
     * Muestra el detalle de un lugar específico.
     * Se conecta a la ruta GET /lugares/{id}
     *
     * Laravel inyecta automáticamente el {id} de la URL como parámetro
     * de este método, gracias a que coincide el nombre.
     */
    public function show(int $id)
    {
        $lugar = Lugar::buscarPorId($id);

        // Si no existe un lugar con ese id, respondemos con un 404
        // en vez de dejar que la aplicación falle de forma confusa.
        if (!$lugar) {
            abort(404, 'Lugar turístico no encontrado');
        }

        return view('lugares.show', [
            'lugar' => $lugar,
        ]);
    }
}
