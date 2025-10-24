<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de inicio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            color: #333;
            margin: 0;
        }
        nav {
            background: #2c3e50;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            padding: 20px;
        }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('inicio') }}">Inicio</a>
        <a href="{{ route('suma.index') }}">Suma</a>
        <a href="{{ route('productos.index') }}">Productos</a>
    </nav>

    <main>
        <h1>Bienvenido</h1>
        <p>
            Bienvenido a trabajar con Laravel 12 para comprender cómo funcionan las vistas y controladores.  
            — Camilo Ernesto 192265
        </p>
    </main>

</body>
</html>
