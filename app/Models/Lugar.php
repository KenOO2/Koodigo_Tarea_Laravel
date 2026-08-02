<?php

namespace App\Models;

class Lugar
{
    /**
     * Ruta donde vive nuestro archivo JSON.
     * storage_path() es un helper de Laravel que arma la ruta completa
     * hacia la carpeta storage/ del proyecto.
     */
    protected static function rutaArchivo(): string
    {
        return storage_path('app/data/lugares.json');
    }

    // Lee el archivo JSON completo y lo convierte en un array de PHP.
     
    public static function todos(): array
    {
        //  file_get_contents()  -> lee el archivo como texto plano (string)
        $contenido = file_get_contents(self::rutaArchivo());

        /*json_decode($texto, true) -> convierte ese texto JSON en un array
        *   asociativo de PHP. El segundo parámetro "true" es clave: le dice
        *   a PHP "quiero arrays, no objetos stdClass".
        */
        $lugares = json_decode($contenido, true);

        // Si el JSON estuviera mal formado, json_decode devuelve null.
        // Nos protegemos devolviendo un array vacío en ese caso.
        return $lugares ?? [];
    }

    //Busca un lugar específico por su id.
    public static function buscarPorId(int $id): ?array
    {
        $lugares = self::todos();

        foreach ($lugares as $lugar) {
            if ($lugar['id'] === $id) {
                return $lugar;
            }
        }

        return null;
    }
}
