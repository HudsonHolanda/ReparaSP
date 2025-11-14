<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>419 - Sessão expirada</title>
  <link rel="stylesheet" href="https://reparasp.up.railway.app/assets/css/errors.css">
</head>
<body>
  <div class="error-container">
    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo ReparaSP" class="error-logo">
    <h1 class="error-title">419</h1>
    <p class="error-message">Sua sessão expirou. Por favor, atualize a página ou faça login novamente.</p>
    <a href="{{ url()->previous() }}" class="error-button">Atualizar</a>
  </div>
  <footer>ReparaSP © {{ date('Y') }}</footer>
</body>
</html>
