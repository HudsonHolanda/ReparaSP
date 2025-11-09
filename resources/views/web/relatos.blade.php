<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatos</title>
    <link href="https://reparasp.up.railway.app/assets/css/relatos.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body>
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
        <a href="{{ route('reports.index') }}" class="active">Relatos</a>
        @if(!auth('agent')->check())
          <a href="{{ route('reports.create') }}">Relatar</a>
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

    <!-- Main Content -->
    <section class="relatos" aria-labelledby="titulo-relatos">

  <div class="header">
    <div>
      <h2 id="titulo-relatos">Relatos de Infraestrutura</h2>
      <p class="sub">Veja as ocorrências registradas pela comunidade.</p>
    </div>
    <div class="filters" role="toolbar" aria-label="Filtros de relatos">
      <button class="chip" type="button">Todos</button>
      <button class="chip" type="button">Abertos</button>
      <button class="chip" type="button">Em andamento</button>
      <button class="chip" type="button">Resolvidos</button>
    </div>
  </div>

  <div class="grid" role="list" aria-label="Lista de relatos">
    @forelse($reports as $report)
        <article class="card" role="listitem">
            <img class="thumb"
            src="{{ asset('storage/' . $report->imagem) }}"
            alt="Imagem do relato"
            loading="lazy">
            <div class="body">
                <h3 class="titulo">{{ $report->titulo }}</h3>
                <p class="descricao">{{ $report->descricao }}</p>
                <div class="meta">
                    <span>{{ $report->logradouro ?? 'Local não informado' }}</span>
                    <span class="dot"></span>
                    <time>{{ $report->created_at->format('d M Y') }}</time>
                    <span class="dot"></span>
                    <span class="status" data-level="alta">{{ ucfirst($report->status) }}</span>
                </div>
                <div class="tags">
                    <span class="tag">Infraestrutura</span>
                </div>
                <div class="footer">
                    <a class="btn" href="#">Ver detalhes</a>
                    <span class="counter">0 fotos • 0 apoios</span>
                </div>
            </div>
        </article>
    @empty
        <p>Nenhum relato encontrado.</p>
    @endforelse
</div>

  <div class="pagination" role="navigation" aria-label="Paginação">
    <button class="btn prev" disabled>Anterior</button>
    <span class="page-info">Página 1 de 10</span>
    <button class="btn next">Próximo</button>
  </div>

</section>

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


    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-left">
            <img src="{{url ('assets/img/logo.png')}}" alt="Mapa de SP">
            <span class="footer-title">ReparaSP</span>
            <span class="footer-email">suporte01@gmail.com</span>
            <span class="footer-phone">+55 11 4002 8922</span>
        </div>

        <!-- Menu -->
        <nav class="nav-links" id="nav-menu">
            <a href="{{ route('index') }}">Home</a>
            <a href="{{ route('reports.index') }}" class="active">Relatos</a>
            @if(!auth('agent')->check())
            <a href="{{ route('reports.create') }}">Relatar</a>
            @endif
            <a href="{{ route('sobre') }}">Sobre</a>
        </nav>

        <div class="footer-copy">
            Copyright © Etec Carapicuíba, todos os direitos reservados
        </div>
    </footer>

</body>
</html>
