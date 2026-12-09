<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Throwable;

class LibroController extends Controller
{
    private const RULES = [
        'autor_id' => 'required|exists:autors,id',
        'titulo' => 'required|string|max:200',
        'isbn' => [
            'required',
            'unique:libros,isbn',
            'regex:/^(\d{10}|\d{13})$/'
        ],
        'anio_publicacion' => 'required|integer|min:1000|max:' . PHP_INT_MAX,
        'paginas' => 'nullable|integer|min:1',
        'sinopsis' => 'nullable|string|max:2000',
    ];

    private const MESSAGES = [
        //Autor
        'autor_id.required' => 'El autor es obligatorio.',
        'autor_id.exists' => 'El autor seleccionado no existe.',

        //Título
        'titulo.required' => 'El título es obligatorio.',
        'titulo.max' => 'El título no puede superar los 200 caracteres.',

        //ISBN
        'isbn.required' => 'El ISBN es obligatorio.',
        'isbn.unique' => 'El ISBN ya está registrado.',
        'isbn.regex' => 'El ISBN debe tener 10 o 13 dígitos sin guiones.',

        //Año de publicación
        'anio_publicacion.required' => 'El año de publicación es obligatorio.',
        'anio_publicacion.integer' => 'El año de publicación debe ser un número entero.',
        'anio_publicacion.min' => 'El año de publicación debe ser como mínimo 1000.',
        'anio_publicacion.max' => 'El año de publicación no puede ser posterior al año actual.',

        //Páginas
        'paginas.integer' => 'El número de páginas debe ser un número entero.',
        'paginas.min' => 'El libro debe tener al menos una página.',

        //Sinopsis
        'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.',
    ];


    public function index(): View
    {
        $libros = Libro::with('autor')
            ->orderBy('titulo')
            ->get();

        return view('libro.index', ['libros' => $libros]);
    }


    public function create(): View
    {
        $autores = Autor::orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('libro.create', ['autores' => $autores]);
    }


    public function store(Request $request): RedirectResponse
    {
        //1º Validar
        $rules = self::RULES;
        $rules['anio_publicacion'] = 'required|integer|min:1000|max:' . date('Y');

        $datos = $request->validate($rules, self::MESSAGES);

        //2º Crear el libro
        try {
            Libro::create($datos);

        } catch (QueryException $e) {

            return back()->withInput()->withErrors([
                'error' => 'No se ha podido guardar el libro en la base de datos.'
            ]);

        } catch (Throwable $e) {

            return back()->withInput()->withErrors([
                'error' => 'Se ha producido un error al crear el libro.'
            ]);
        }

        return redirect()
            ->route('libro.index')
            ->with(['success' => 'Libro creado correctamente.']);
    }

    public function edit(Libro $libro): View
{
    $autores = Autor::orderBy('apellidos')
        ->orderBy('nombre')
        ->get();

    return view('libro.edit', [
        'libro' => $libro,
        'autores' => $autores
    ]);
}

public function update(Request $request, Libro $libro): RedirectResponse
{
    //1º Validar
    $datos = $request->validate([
        'autor_id' => 'required|exists:autors,id',
        'titulo' => 'required|string|max:200',
        'isbn' => [
            'required',
            'regex:/^(\d{10}|\d{13})$/',
            'unique:libros,isbn,' . $libro->id
        ],
        'anio_publicacion' => 'required|integer|min:1000|max:' . date('Y'),
        'paginas' => 'nullable|integer|min:1',
        'sinopsis' => 'nullable|string|max:2000',
    ], self::MESSAGES);

    //2º Actualizar el libro
    try {

        $libro->update($datos);

    } catch (QueryException $e) {

        return back()->withInput()->withErrors([
            'error' => 'No se ha podido actualizar el libro en la base de datos.'
        ]);

    } catch (Throwable $e) {

        return back()->withInput()->withErrors([
            'error' => 'Se ha producido un error al actualizar el libro.'
        ]);
    }

    return redirect()
        ->route('libro.index')
        ->with(['success' => 'Libro actualizado correctamente.']);
}


public function destroy(Libro $libro): RedirectResponse
{
    try {

        $libro->delete();

    } catch (QueryException $e) {

        return back()->withErrors([
            'error' => 'No se ha podido eliminar el libro de la base de datos.'
        ]);

    } catch (Throwable $e) {

        return back()->withErrors([
            'error' => 'Se ha producido un error al eliminar el libro.'
        ]);
    }

    return redirect()
        ->route('libro.index')
        ->with(['success' => 'Libro eliminado correctamente.']);
}


}