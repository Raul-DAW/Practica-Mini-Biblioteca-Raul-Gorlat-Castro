<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Autor;
use App\Models\Libro;

class AdminController extends Controller
{
    public function index()
    {
        $autores = Autor::count();
        $libros = Libro::count();

        return view('admin.index', compact('autores', 'libros'));
    }
}
