<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saludo - Laravel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 600px;
            animation: fadeIn 0.6s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .greeting {
            font-size: 1.5em;
            color: #666;
            margin-bottom: 15px;
        }
        
        .name {
            font-size: 3.5em;
            font-weight: 700;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 30px;
            text-transform: capitalize;
        }
        
        .wave {
            font-size: 4em;
            display: inline-block;
            animation: wave 1s ease-in-out infinite;
        }
        
        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(20deg); }
            75% { transform: rotate(-20deg); }
        }
        
        .info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 4px solid #f5576c;
        }
        
        .info p {
            margin: 5px 0;
            font-size: 0.95em;
            color: #666;
        }
        
        .description {
            color: #777;
            font-size: 1.1em;
            margin-top: 20px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="wave">👋</div>
        <p class="greeting">Hola,</p>
        <h1 class="name">{{ $nombre }}</h1>
        
        <p class="description">
            Este es un saludo personalizado generado dinámicamente mediante parámetros de ruta en Laravel.
        </p>
        
        <div class="info">
            <p><strong>Ruta:</strong> /saludo/{{ $nombre }}</p>
            <p><strong>Controlador:</strong> PaginaController@saludo</p>
            <p><strong>Vista:</strong> saludo.blade.php</p>
            <p><strong>Parámetro recibido:</strong> {{ $nombre }}</p>
        </div>
    </div>
</body>
</html>
