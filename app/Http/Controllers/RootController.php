<?php

namespace App\Http\Controllers;

/** Lite: la raíz solo dice quién es (sirve para comprobar que está viva). Invocable para poder cachear rutas. */
class RootController extends Controller
{
    public function __invoke()
    {
        return response()->json(['name' => config('app.name', 'AgroLink'), 'edition' => 'lite']);
    }
}
