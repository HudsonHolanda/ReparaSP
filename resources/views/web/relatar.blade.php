<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatar</title>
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

    <!-- Botão hambúrguer -->
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- Menu -->
    <nav class="nav-links" id="nav-menu">
        <a href="{{ route('index') }}">Home</a>
        <a href="{{ route('reports.index') }}">Relatos</a>
        @if(!auth('agent')->check())
          <a href="{{ route('reports.create') }}" class="active">Relatar</a>
        @endif
        <a href="{{ route('sobre') }}">Sobre</a>

        {{-- Dropdown Mobile --}}
        @if(!auth('web')->check() && !auth('agent')->check())
        <div class="dropdown">
          <button class="dropdown-toggle mobile-only">Iniciar Sessão ▾</button>
          <div class="btn white dropdown-menu">
            <a href="{{ route('login.page') }}">Cidadão</a>
            <a href="{{ route('agent.page') }}">Agente Político</a>
          </div>
        </div>
        @endif

    </nav>

    <!-- Botões / dropdown fora do nav -->
    <div class="auth-buttons desktop-only">
        @if(!auth('web')->check() && !auth('agent')->check())
            <div class="dropdown">
              <button class="dropdown-toggle">Iniciar Sessão ▾</button>
              <div class="btn white dropdown-menu">
                <a href="{{ route('login.page') }}">Cidadão</a>
                <a href="{{ route('agent.page') }}">Agente Político</a>
              </div>
            </div>
        @endif

        @auth('web')
            <div class="user-menu">
                <a href="{{ route('reports.my') }}" class="btn white">Meus Relatos</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn red">Sair</button>
                </form>
            </div>
        @endauth

        @auth('agent')
            <div class="user-menu">
                <a href="{{ route('dashboard') }}" class="btn white active">Dashboard</a>
                <form method="POST" action="{{ route('agent.logout') }}">
                    @csrf
                    <button type="submit" class="btn red">Sair</button>
                </form>
            </div>
        @endauth
    </div>
</header>

  <!-- Conteúdo Principal -->
  <main class="main-content">
      <div class="container">
          <h1>Criar Relato</h1>

          <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="relato-form">
              @csrf

              <!-- Título -->
              <div class="form-group">
                  <label>
                      Título do Relato:
                      <input type="text" name="titulo" id="titulo" placeholder="Ex: Buraco na rua..." maxlength="64" required
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:18rem;">
                  </label>
              </div>

              <!-- Descrição -->
              <div class="form-group">
                  <label for="descricao">Descrição:</label>
                  <textarea name="descricao" id="descricao" rows="4" placeholder="Descreva o problema..." required></textarea>
              </div>

              <!-- CEP e Complemento -->
              <div class="form-group">
                  <label>
                      CEP:
                      <input type="text" id="cep" name="cep" placeholder="00000000" maxlength="8" required
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:5.5rem;">
                      <span id="cep-error" style="color:red;font-size:12px;display:none;">Formato inválido</span>
                  </label>

                  <label>
                      Referência (Opcional):
                      <input type="text" name="referencia" id="referencia" placeholder="Ex: Próximo ao mercado..." maxlength="64"
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:15rem;">
                  </label>

                  <!-- Campos ocultos preenchidos pelo ViaCEP -->
                  <input type="hidden" name="logradouro" id="endereco">
                  <input type="hidden" name="complemento" id="complemento">
                  <input type="hidden" name="bairro" id="bairro">
                  <input type="hidden" name="localidade" id="cidade">
              </div>

              <!-- Upload da imagem -->
              <div class="form-group">
                  <label for="foto">Upload da Foto:</label>
                  <input type="file" name="imagem" id="foto" accept="image/*" required>
              </div>

              <button type="submit" class="btn-submit">Enviar Relato</button>
          </form>
      </div>

      <script>
          // Toggle do menu hambúrguer
          const hamburger = document.getElementById('hamburger');
          const navMenu = document.getElementById('nav-menu');

          hamburger.addEventListener('click', () => {
              hamburger.classList.toggle('active');
              navMenu.classList.toggle('active');
          });

          // Garante que todos os dropdowns (mobile e desktop) funcionem
          document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
              toggle.addEventListener('click', (e) => {
                  e.stopPropagation(); // Evita conflito com outros cliques
                  const dropdown = toggle.parentElement;

                  // Fecha outros dropdowns abertos
                  document.querySelectorAll('.dropdown').forEach(d => {
                      if (d !== dropdown) d.classList.remove('active');
                  });

                  // Alterna o menu atual
                  dropdown.classList.toggle('active');
              });
          });

          // Fecha o menu ao clicar fora (opcional, melhora UX)
          document.addEventListener('click', () => {
              document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
          });
        </script>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
      <div class="footer-left">
          <img src="{{url('assets/img/logo.png')}}" alt="Mapa de SP">
          <span class="footer-title">ReparaSP</span>
          <span class="footer-email">suporte01@gmail.com</span>
          <span class="footer-phone">+55 11 4002 8922</span>
      </div>

      <nav class="nav-links">
            <a href="https://reparasp.up.railway.app/">Home</a>
            <a href="https://reparasp.up.railway.app/web/relatos">Relatos</a>
            <a href="https://reparasp.up.railway.app/web/relatar" class="active">Relatar</a>
            <a href="https://reparasp.up.railway.app/web/sobre">Sobre</a>
        </nav>

      <div class="footer-copy">
          Copyright © Etec Carapicuíba
      </div>
  </footer>


</body>
</html>
