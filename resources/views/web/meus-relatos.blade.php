<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Relatos</title>
    <link href="https://reparasp.up.railway.app/assets/css/relatos.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        .card .footer {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: space-between;
        }
        .card .footer .actions {
            display: flex;
            gap: 8px;
        }
        .btn.yellow {
            background-color: #f59e0b;
            color: #fff;
            transition: 0.2s;
        }
        .btn.yellow:hover {
            background-color: #d97706;
        }
        .btn.red_ {
            background-color: #e63946;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn.red_:hover {
            background-color: #c92a3a;
        }
    </style>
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
            <a href="{{ route('reports.index') }}">Relatos</a>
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

            @auth('web')
                <div class="user-menu mobile-only" id="mobileAuth">
                    <a href="{{ route('reports.my') }}" class="btn white">Meus Relatos</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn red" id="mobileAuthButton">Sair</button>
                    </form>
                </div>
            @endauth

            @auth('agent')
                <div class="user-menu mobile-only" id="mobileAuth">
                    <a href="{{ route('dashboard') }}" class="btn white">Dashboard</a>
                    <form method="POST" action="{{ route('agent.logout') }}">
                        @csrf
                        <button type="submit" class="btn red" id="mobileAuthButton">Sair</button>
                    </form>
                </div>
            @endauth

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
                    <a href="{{ route('reports.my') }}" class="btn white active">Meus Relatos</a>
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


  <!-- CONTEÚDO -->
  <main class="main-content">
      <section class="relatos" aria-labelledby="titulo-relatos">
          <div class="header">
              <div>
                  <h2 id="titulo-relatos">Meus Relatos</h2>
                  <p class="sub">Gerencie os relatos que você criou.</p>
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
                          <div class="actions">
                              <a class="btn yellow" href="{{ route('reports.edit', $report->id) }}">
                                  <i class="fas fa-edit"></i> Editar
                              </a>

                              <form action="{{ route('reports.destroy', $report->id) }}" method="POST" style="display:inline">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn red_"
                                          onclick="return confirm('Tem certeza que deseja excluir este relato?')">
                                      <i class="fas fa-trash"></i> Excluir
                                  </button>
                              </form>
                          </div>

                          <span class="counter">1 foto • 0 apoios</span>
                      </div>
                  </div>
              </article>
              @empty
              <p>Você ainda não criou nenhum relato.</p>
              @endforelse
          </div>
      </section>
  </main>

  <script>
      // Menu hambúrguer
      const hamburger = document.getElementById('hamburger');
      const navMenu = document.getElementById('nav-menu');
      hamburger.addEventListener('click', () => {
          hamburger.classList.toggle('active');
          navMenu.classList.toggle('active');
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
            <a href="{{ route('reports.index') }}">Relatos</a>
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
