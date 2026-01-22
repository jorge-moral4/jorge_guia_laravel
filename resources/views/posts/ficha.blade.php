@extends('plantilla')

@section('titulo', 'Ficha del post')

@section('contenido')
    <h1>Ficha del post {{ $id }}</h1>
    <p>Mostrando la información del post con ID {{ $id }}.</p>
@endsection
