@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="mb-4 text-end">
        <a href="{{ route('libro.create') }}" class="btn btn-secondary">
            Nuevo libro
        </a>
    </div>

    <h2>Listado de libros</h2>

    <div class="row">

        <div class="col-md-10 mx-auto">

            <div class="mb-3">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>ISBN</th>
                            <th>Año</th>
                            <th>Páginas</th>
                            <th>Sinopsis</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($libros as $libro)

                            <tr>
                                <td>{{ $libro->titulo }}</td>
                                <td>
                                    {{ $libro->autor->nombre }}
                                    {{ $libro->autor->apellidos }}
                                </td>
                                <td>{{ $libro->isbn }}</td>
                                <td>{{ $libro->anio_publicacion }}</td>
                                <td>{{ $libro->paginas }}</td>
                                <td>{{ $libro->sinopsis }}</td>
                                <td class="text-nowrap">

    <div class="d-flex align-items-center justify-content-center gap-2">

        <a href="{{ route('libro.edit', $libro) }}"
           class="btn btn-secondary btn-sm">
            Editar
        </a>

        <form
            data-message="{{ $libro->titulo }}"
            class="confirm-dialog m-0"
            action="{{ route('libro.destroy', $libro) }}"
            method="POST"
        >

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger btn-sm">
                Borrar
            </button>

        </form>

    </div>

</td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection