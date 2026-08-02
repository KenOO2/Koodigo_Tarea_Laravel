<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'Catálogo Turístico de El Salvador')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f5; color: #222; }
        header { background: #0d5c46; color: white; padding: 1rem 2rem; }
        header a { color: white; text-decoration: none; margin-right: 1.2rem; font-weight: bold; }
        main { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 8px; padding: 1.2rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .badge { display: inline-block; background: #e6f2ee; color: #0d5c46; padding: 2px 10px; border-radius: 12px; font-size: 0.8rem; margin-right: 6px; }
        .precio { font-weight: bold; color: #0d5c46; }
        a.boton { display: inline-block; margin-top: 10px; background: #0d5c46; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; }
        .alerta-exito { background: #d4f7dc; border: 1px solid #33a852; padding: 10px; border-radius: 6px; margin-bottom: 1rem; }
        .alerta-error { background: #fdd; border: 1px solid #c00; padding: 10px; border-radius: 6px; margin-bottom: 1rem; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 16px; background: #0d5c46; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('lugares.index') }}">🇸🇻 Catálogo Turístico</a>
        <a href="{{ route('contacto.create') }}">Contacto</a>
    </header>

    <main>
        @yield('contenido')
    </main>
</body>
</html>
