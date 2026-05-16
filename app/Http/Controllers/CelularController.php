<?php

namespace App\Http\Controllers;

use App\Models\Celular; // Asegúrate de que esta línea esté presente
use Illuminate\Http\Request;

class CelularController extends Controller
{
    public function index()
    {
        $celulares = Celular::all();
return view('celulares', compact('celulares'));
    }
}
