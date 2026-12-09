@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Panel de administración</h1>

    <p>Número de autores: {{ $autores }}</p>
    <p>Número de libros: {{ $libros }}</p>
</div>
@endsection