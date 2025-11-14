<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Manutenção</title>
  <link rel="stylesheet" href="https://reparasp.up.railway.app/assets/css/errors.css">
</head>
<body>
  <div class="error-container">
    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo ReparaSP" class="error-logo">
    <h1 class="error-title">503</h1>
    <p class="error-message">O ReparaSP está passando por manutenção no momento.<br>Volte em instantes para continuar acompanhando os relatos.</p>
    <a href="{{ url('/') }}" class="error-button">Voltar à Home</a>
  </div>
  <footer>ReparaSP © {{ date('Y') }}</footer>
</body>
</html>
