<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acortador de URLs</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div id="header">
            <h1>Acortador de URLs</h1>
        </div>
    </header>
    
    <main>
        <div class="container" id="resultado">
            <p>Enlace acortado con exito</p>
            <h2><a href="{{ $enlace }}" target="_blank">{{ $enlace }}</a></h2>
            <div id="button-container">
                <a href="/form_url" class="button">Generar otro enlace</a>
            </div>
            
        </div>
    </main>

    <footer>
        <div id="footer-container">
            <p>2026 Acortador de URLs - @Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>