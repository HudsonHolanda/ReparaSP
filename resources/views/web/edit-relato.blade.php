<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Relato</title>
    <link href="https://reparasp.up.railway.app/assets/css/relatar.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body class="flex flex-col min-h-screen">

  <!-- HEADER -->
  <header class="header">
      <div class="logo">
          <img src="{{ url('assets/img/logo.png') }}" alt="Mapa de SP">
          <span>ReparaSP</span>
      </div>

        <nav class="nav-links">
            <a href="https://reparasp.up.railway.app/web/index">Home</a>
            <a href="https://reparasp.up.railway.app/web/relatos">Relatos</a>
            <a href="https://reparasp.up.railway.app/web/relatar">Relatar</a>
            <a href="https://reparasp.up.railway.app/web/sobre">Sobre</a>
        </nav>

        <div class="auth-buttons">
            @guest
                <a href="{{ route('login.page') }}" class="btn white">Iniciar Sessão</a>
            @endguest

            @auth
                <div class="user-menu">
                    <img src="{{ url('assets/img/user-icon.png') }}" class="profile-icon" alt="Perfil">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn white"><a href="{{ route('reports.my') }}">Meus Relatos</a></button>
                        <button type="submit" class="btn red">Sair</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

  <!-- Conteúdo Principal -->
  <main class="main-content">
      <div class="container">
          <h1>Editar Relato</h1>

          <form action="{{ route('reports.update', $report->id) }}" method="POST" enctype="multipart/form-data" class="relato-form">
              @csrf
              @method('PUT')

              <!-- Título -->
              <div class="form-group">
                  <label>
                      Título do Relato:
                      <input type="text" name="titulo" value="{{ $report->titulo }}" maxlength="64" required
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:18rem;">
                  </label>
              </div>

              <!-- Descrição -->
              <div class="form-group">
                  <label for="descricao">Descrição:</label>
                  <textarea name="descricao" id="descricao" rows="4" required>{{ $report->descricao }}</textarea>
              </div>

              <!-- CEP e Referência -->
              <div class="form-group">
                  <label>
                      CEP:
                      <input type="text" name="cep" value="{{ $report->cep }}" maxlength="8" required
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:5.5rem;">
                  </label>

                  <label>
                      Referência (Opcional):
                      <input type="text" name="referencia" value="{{ $report->referencia }}" maxlength="64"
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:15rem;">
                  </label>
              </div>

              <!-- Upload da imagem -->
              <div class="form-group">
                  <label for="foto">Atualizar Foto:</label>
                  <input type="file" name="imagem" id="foto" accept="image/*">
                  <p style="font-size: 0.9rem; color:#555;">Deixe em branco caso não queira alterar a imagem.</p>
              </div>

              <button type="submit" class="btn-submit">Atualizar Relato</button>
          </form>
      </div>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
      <div class="footer-left">
          <img src="{{ url('assets/img/logo.png') }}" alt="Mapa de SP">
          <span class="footer-title">ReparaSP</span>
          <span class="footer-email">suporte01@gmail.com</span>
          <span class="footer-phone">+55 11 4002 8922</span>
      </div>

      <nav class="nav-links">
            <a href="https://reparasp.up.railway.app/web/index">Home</a>
            <a href="https://reparasp.up.railway.app/web/relatos">Relatos</a>
            <a href="https://reparasp.up.railway.app/web/relatar">Relatar</a>
            <a href="https://reparasp.up.railway.app/web/sobre">Sobre</a>
        </nav>

      <div class="footer-copy">
          Copyright © Etec Carapicuíba
      </div>
  </footer>

</body>
</html>
