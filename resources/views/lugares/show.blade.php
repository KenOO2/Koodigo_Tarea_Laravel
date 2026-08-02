@extends('layouts.app')

@section('titulo', $lugar['titulo'])

@section('contenido')
    <a href="{{ route('lugares.index') }}">&larr; Volver al listado</a>

    <div class="card" style="margin-top: 1rem;">
        <h1>{{ $lugar['titulo'] }}</h1>
        <span class="badge">{{ $lugar['departamento'] }}</span>
        <span class="badge">{{ $lugar['categoria'] }}</span>

        <p>{{ $lugar['descripcion'] }}</p>

        <ul>
            <li><strong>Horario:</strong> {{ $lugar['horario'] }}</li>
            <li>
                <strong>Precio de entrada:</strong>
                @if ($lugar['precio_entrada'] > 0)
                    ${{ $lugar['precio_entrada'] }}
                @else
                    Gratis
                @endif
            </li>
        </ul>

        <a class="boton" href="{{ route('contacto.create') }}">
            Solicitar más información
        </a>
    </div>
@endsection
