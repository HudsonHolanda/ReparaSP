<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servidor iniciando | ReparaSP</title>
    <style>
        body {
            background: #f5f7fb;
            color: #343d4e;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
            text-align: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .logo img {
            width: 60px;
            height: auto;
        }

        h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            color: #7084C6;
        }

        p {
            font-size: 1rem;
            color: #555;
            max-width: 320px;
        }

        .loader {
            border: 6px solid #e5e7eb;
            border-top: 6px solid #7084C6;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 25px 0;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .btn {
            display: inline-block;
            background-color: #7084C6;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn:hover {
            background-color: #566bb5;
        }
    </style>
</head>
<body>
    <div class="logo">
        <img src="{{ url('assets/img/logo.png') }}" alt="Logo ReparaSP">
        <span><strong>ReparaSP</strong></span>
    </div>

    <h1>Servidor iniciando ☕</h1>
    <p>Nosso servidor está sendo ativado. Isso pode levar alguns segundos.</p>
    <div class="loader"></div>
    <a href="{{ url('/') }}" class="btn">Atualizar Página</a>

    <script>
        // Atualiza automaticamente após alguns segundos
        setTimeout(() => {
            location.reload();
        }, 5000);
    </script>
</body>
</html>
