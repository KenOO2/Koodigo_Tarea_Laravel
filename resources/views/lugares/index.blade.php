@extends('layouts.app')

@section('titulo', 'Lugares Turísticos')

@section('contenido')
    <h1>Destinos turísticos de El Salvador</h1>

    {{-- @forelse es como un @foreach, pero con un caso especial:
         si el array viene vacío, muestra el bloque @empty en su lugar --}}
    @forelse ($lugares as $lugar)
        <div class="card">
            <h2>{{ $lugar['titulo'] }}</h2>
            <span class="badge">{{ $lugar['departamento'] }}</span>
            <span class="badge">{{ $lugar['categoria'] }}</span>
            <p>{{ $lugar['descripcion'] }}</p>
            <p class="precio">
                @if ($lugar['precio_entrada'] > 0)
                    Entrada: ${{ $lugar['precio_entrada'] }}
                @else
                    Entrada gratuita
                @endif
            </p>
            <a class="boton" href="{{ route('lugares.show', $lugar['id']) }}">Ver detalle</a>
        </div>
    @empty
        <p>No hay lugares turísticos disponibles por el momento.</p>
    @endforelse
@endsection
