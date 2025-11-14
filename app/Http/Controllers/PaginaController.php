<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaginaController extends Controller
{
    /**
     * Muestra la vista de bienvenida estática
     */
    public function bienvenida()
    {
        return view('bienvenida');
    }

    /**
     * Muestra un saludo personalizado con el nombre proporcionado
     *
     * @param string $nombre
     * @return \Illuminate\View\View
     */
    public function saludo($nombre)
    {
        return view('saludo', ['nombre' => $nombre]);
    }
}
