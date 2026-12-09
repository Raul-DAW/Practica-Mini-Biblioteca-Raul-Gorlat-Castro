@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <h2 class="mb-4">Crear autor</h2>

            <form action="{{ route('autor.store') }}" method="POST" novalidate>

                @csrf {{-- Medida de seguridad que se usa con todas las rutas que no sean GET --}}


                {{-- Nombre --}}
                <div class="mb-3">

                    <label for="nombre" class="form-label">
                        Nombre:
                    </label>

                    <input
                        type="text"
                        value="{{ old('nombre') }}"
                        id="nombre"
                        name="nombre"
                        class="form-control"
                        maxlength="100"
                        placeholder="Introduce el nombre del autor"
                        required>

                </div>

                @error('nombre')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror


                {{-- Apellidos --}}
                <div class="mb-3">

                    <label for="apellidos" class="form-label">
                        Apellidos:
                    </label>

                    <input
                        type="text"
                        value="{{ old('apellidos') }}"
                        id="apellidos"
                        name="apellidos"
                        class="form-control"
                        maxlength="150"
                        placeholder="Introduce los apellidos del autor"
                        required>

                </div>

                @error('apellidos')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror


                {{-- Nacionalidad --}}
                <div class="mb-3">

                    <label for="nacionalidad" class="form-label">
                        Nacionalidad:
                    </label>

                    <input
                        type="text"
                        value="{{ old('nacionalidad') }}"
                        id="nacionalidad"
                        name="nacionalidad"
                        class="form-control"
                        maxlength="60"
                        placeholder="Introduce la nacionalidad del autor">

                </div>

                @error('nacionalidad')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror


                {{-- Fecha de nacimiento --}}
                <div class="mb-3">

                    <label for="fecha_nacimiento" class="form-label">
                        Fecha de nacimiento:
                    </label>

                    <input
                        type="date"
                        value="{{ old('fecha_nacimiento') }}"
                        id="fecha_nacimiento"
                        name="fecha_nacimiento"
                        max="{{ now()->format('Y-m-d') }}"
                        class="form-control">

                </div>

                @error('fecha_nacimiento')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror


                {{-- Botón --}}
                <button type="submit" class="btn btn-primary">
                    Crear autor
                </button>

            </form>

        </div>

    </div>

</div>

@endsection