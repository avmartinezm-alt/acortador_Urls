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
        <div class="container" id="form-container">
            <h2>Ingrese una Url para acortarla</h2>
            <form action="/url_acortado" method="POST">
                @csrf
                <div id="input-container">
                    <input type="url" name="original_url" id="original_url" placeholder="https://ejemplo.com">
                </div>  
                <div id="button-container">
                    <button type="submit">Acortar URL</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <div id="footer-container">
            <p>2026 Acortador de URLs - @Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>