<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Throwable;

class AutorController extends Controller
{
    private const RULES = [
        'nombre' => 'required|string|max:100',
        'apellidos' => 'required|string|max:150',
        'nacionalidad' => 'nullable|string|max:60',
        'fecha_nacimiento' => 'nullable|date|before:today',
    ];

    private const MESSAGES = [
        //Nombre
        'nombre.required' => 'El nombre es obligatorio.',
        'nombre.max' => 'El nombre no puede superar los 100 caracteres.',

        //Apellidos
        'apellidos.required' => 'Los apellidos son obligatorios.',
        'apellidos.max' => 'Los apellidos no pueden superar los 150 caracteres.',

        //Nacionalidad
        'nacionalidad.max' => 'La nacionalidad no puede superar los 60 caracteres.',

        //Fecha de nacimiento
        'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
        'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
    ];


    public function index(): View
    {
        $autores = Autor::orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('autor.index', [
            'autores' => $autores
        ]);
    }


    public function create(): View
    {
        return view('autor.create');
    }


    public function store(Request $request): RedirectResponse
    {
        //1º Validar
        $datos = $request->validate(self::RULES, self::MESSAGES);

        //2º Crear el autor
        try {
            Autor::create($datos);

        } catch (QueryException $e) {

            return back()->withInput()->withErrors([
                'error' => 'No se ha podido guardar el autor en la base de datos.'
            ]);

        } catch (Throwable $e) {

            return back()->withInput()->withErrors([
                'error' => 'Se ha producido un error al crear el autor.'
            ]);
        }

        return redirect()
            ->route('autor.index')
            ->with(['success' => 'Autor creado correctamente.']);
    }

    public function edit(Autor $autor): View
{
    return view('autor.edit', ['autor' => $autor]);
}


public function update(Request $request, Autor $autor): RedirectResponse
{
    //1º Validar
    $datos = $request->validate(self::RULES, self::MESSAGES);

    //2º Actualizar el autor
    try {

        $autor->update($datos);

    } catch (QueryException $e) {

        return back()->withInput()->withErrors([
            'error' => 'No se ha podido actualizar el autor en la base de datos.'
        ]);

    } catch (Throwable $e) {

        return back()->withInput()->withErrors([
            'error' => 'Se ha producido un error al actualizar el autor.'
        ]);
    }

    return redirect()
        ->route('autor.index')
        ->with(['success' => 'Autor actualizado correctamente.']);
}


public function destroy(Autor $autor): RedirectResponse
{
    try {

        $autor->delete();

    } catch (QueryException $e) {

        return back()->withErrors([
            'error' => 'No se puede eliminar el autor porque tiene libros asociados.'
        ]);

    } catch (Throwable $e) {

        return back()->withErrors([
            'error' => 'Se ha producido un error al eliminar el autor.'
        ]);
    }

    return redirect()
        ->route('autor.index')
        ->with(['success' => 'Autor eliminado correctamente.']);
}
}