@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <h2 class="mb-4">Editar libro</h2>

            <form action="{{ route('libro.update', $libro) }}" method="POST" novalidate>

                @method('PUT')
                @csrf


                {{-- Autor --}}
                <div class="mb-3">

                    <label for="autor_id" class="form-label">
                        Autor:
                    </label>

                    <select
                        name="autor_id"
                        id="autor_id"
                        class="form-select"
                        required>

                        @foreach($autores as $autor)

                            <option
                                value="{{ $autor->id }}"
                                @selected(old('autor_id', $libro->autor_id) == $autor->id)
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
                        id="titulo"
                        name="titulo"
                        class="form-control"
                        maxlength="200"
                        placeholder="Introduce el título del libro"
                        value="{{ old('titulo', $libro->titulo) }}"
                        required>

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
                        id="isbn"
                        name="isbn"
                        class="form-control"
                        maxlength="13"
                        placeholder="Introduce el ISBN"
                        value="{{ old('isbn', $libro->isbn) }}"
                        required>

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
                        id="anio_publicacion"
                        name="anio_publicacion"
                        class="form-control"
                        min="1000"
                        max="{{ date('Y') }}"
                        value="{{ old('anio_publicacion', $libro->anio_publicacion) }}"
                        required>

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
                        id="paginas"
                        name="paginas"
                        class="form-control"
                        min="1"
                        value="{{ old('paginas', $libro->paginas) }}">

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
                        id="sinopsis"
                        name="sinopsis"
                        class="form-control"
                        maxlength="2000"
                    >{{ old('sinopsis', $libro->sinopsis) }}</textarea>

                </div>

                @error('sinopsis')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror


                {{-- Botón --}}
                <button type="submit" class="btn btn-primary">
                    Editar libro
                </button>

                <a href="{{ route('libro.index') }}" class="btn btn-secondary">
                    Volver
                </a>

            </form>

        </div>

    </div>

</div>

@endsection