@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="mb-4 text-end">
        <a href="{{ route('autor.create') }}" class="btn btn-secondary">
            Nuevo autor
        </a>
    </div>

    <h2>Listado de autores</h2>

    <div class="row">

        <div class="col-md-10 mx-auto">

            <div class="mb-3">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Apellidos</th>
                            <th>Nacionalidad</th>
                            <th>Fecha de nacimiento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($autores as $autor)

                            <tr>
                                <td>{{ $autor->nombre }}</td>
                                <td>{{ $autor->apellidos }}</td>
                                <td>{{ $autor->nacionalidad }}</td>
                                <td>{{ $autor->fecha_nacimiento }}</td>
                                <td class="text-nowrap">

    <div class="d-flex align-items-center justify-content-center gap-2">

        <a href="{{ route('autor.edit', $autor) }}"
           class="btn btn-secondary btn-sm">
            Editar
        </a>

        <form
            data-message="{{ $autor->nombre . ' ' . $autor->apellidos }}"
            class="confirm-dialog m-0"
            action="{{ route('autor.destroy', $autor) }}"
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