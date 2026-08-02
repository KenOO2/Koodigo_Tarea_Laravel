@extends('layouts.app')

@section('titulo', 'Contacto')

@section('contenido')
    <h1>Solicita más información</h1>

    {{-- Mensaje de éxito: solo aparece si existe la variable de sesión 'exito' --}}
    @if (session('exito'))
        <div class="alerta-exito">{{ session('exito') }}</div>
    @endif

    {{-- Errores de validación: Laravel los pone automáticamente
         disponibles en la variable $errors en cualquier vista --}}
    @if ($errors->any())
        <div class="alerta-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contacto.store') }}">
        {{-- @csrf genera un campo oculto con un token de seguridad.
             Laravel lo exige en todo formulario POST para protegerte
             de ataques de falsificación de peticiones entre sitios. --}}
        @csrf

        <label for="nombre">Nombre completo</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}">

        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}">

        <label for="lugar_interes">Lugar de interés (opcional)</label>
        <input type="text" name="lugar_interes" id="lugar_interes" value="{{ old('lugar_interes') }}">

        <label for="mensaje">Mensaje</label>
        <textarea name="mensaje" id="mensaje" rows="4">{{ old('mensaje') }}</textarea>

        <button type="submit">Enviar solicitud</button>
    </form>
@endsection
