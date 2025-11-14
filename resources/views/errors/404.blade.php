<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>404 - Página não encontrada</title>
  <link rel="stylesheet" href="https://reparasp.up.railway.app/assets/css/errors.css">
</head>
<body>
  <div class="error-container">
    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo ReparaSP" class="error-logo">
    <h1 class="error-title">404</h1>
    <p class="error-message">Ops! A página que você tentou acessar não foi encontrada.</p>
    <a href="{{ url('/') }}" class="error-button">Voltar à página inicial</a>
  </div>
  <footer>ReparaSP © {{ date('Y') }} - Todos os direitos reservados</footer>
</body>
</html>
