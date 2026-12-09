@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <h2 class="mb-4">Crear libro</h2>

            @if($autores->isEmpty())

                <div class="alert alert-warning" role="alert">
                    No hay autores registrados.
                    <a href="{{ route('autor.create') }}">
                        Crear un autor
                    </a>
                </div>

            @else

                <form action="{{ route('libro.store') }}" method="POST" novalidate>

                    @csrf {{-- Medida de seguridad que se usa con todas las rutas que no sean GET --}}


                    {{-- Autor --}}
                    <div class="mb-3">

                        <label for="autor_id" class="form-label">
                            Autor:
                        </label>

                        <select
                            name="autor_id"
                            id="autor_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Seleccione un autor
                            </option>

                            @foreach($autores as $autor)

                                <option
                                    value="{{ $autor->id }}"
                                    @selected(old('autor_id') == $autor->id)
                                >
                                    {{ $autor->nombre }} {{ $autor->apellidos }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    @error('autor_id')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror


                    {{-- Título --}}
                    <div class="mb-3">

                        <label for="titulo" class="form-label">
                            Título:
                        </label>

                        <input
                            type="text"
                            name="titulo"
                            id="titulo"
                            class="form-control"
                            value="{{ old('titulo') }}"
                            maxlength="200"
                            placeholder="Introduce el título del libro"
                            required
                        >

                    </div>

                    @error('titulo')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror


                    {{-- ISBN --}}
                    <div class="mb-3">

                        <label for="isbn" class="form-label">
                            ISBN:
                        </label>

                        <input
                            type="text"
                            name="isbn"
                            id="isbn"
                            class="form-control"
                            value="{{ old('isbn') }}"
                            maxlength="13"
                            placeholder="Introduce el ISBN"
                            required
                        >

                    </div>

                    @error('isbn')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror


                    {{-- Año de publicación --}}
                    <div class="mb-3">

                        <label for="anio_publicacion" class="form-label">
                            Año de publicación:
                        </label>

                        <input
                            type="number"
                            name="anio_publicacion"
                            id="anio_publicacion"
                            class="form-control"
                            value="{{ old('anio_publicacion') }}"
                            min="1000"
                            max="{{ date('Y') }}"
                            placeholder="Introduce el año de publicación"
                            required
                        >

                    </div>

                    @error('anio_publicacion')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror


                    {{-- Páginas --}}
                    <div class="mb-3">

                        <label for="paginas" class="form-label">
                            Páginas:
                        </label>

                        <input
                            type="number"
                            name="paginas"
                            id="paginas"
                            class="form-control"
                            value="{{ old('paginas') }}"
                            min="1"
                            placeholder="Introduce el número de páginas"
                        >

                    </div>

                    @error('paginas')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror


                    {{-- Sinopsis --}}
                    <div class="mb-3">

                        <label for="sinopsis" class="form-label">
                            Sinopsis:
                        </label>

                        <textarea
                            name="sinopsis"
                            id="sinopsis"
                            class="form-control"
                            maxlength="2000"
                            placeholder="Introduce la sinopsis del libro"
                        >{{ old('sinopsis') }}</textarea>

                    </div>

                    @error('sinopsis')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror


                    {{-- Botón --}}
                    <button type="submit" class="btn btn-primary">
                        Crear libro
                    </button>

                </form>

            @endif

        </div>

    </div>

</div>

@endsection