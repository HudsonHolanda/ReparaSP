<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <main class="main-content">
        <section class="relatos" aria-labelledby="titulo-relatos">

        <!-- Cabeçalho e filtros -->
        <div class="header">
            <div>
            <h2 id="titulo-relatos" style="color: #fff">Relatos de Infraestrutura</h2>
            <p class="sub" style="color: #ccc">Veja as ocorrências registradas pela comunidade.</p>
            </div>

            <div class="filters" role="toolbar" aria-label="Filtros de relatos">
                <a href="{{ route('reports.index', ['status' => 'todos']) }}" 
                    class="chip {{ ($status ?? 'todos') === 'todos' ? 'active' : '' }}">Todos</a>
                <a href="{{ route('reports.index', ['status' => 'pendente']) }}" 
                    class="chip {{ ($status ?? '') === 'pendente' ? 'active' : '' }}">Abertos</a>
                <a href="{{ route('reports.index', ['status' => 'em-andamento']) }}" 
                    class="chip {{ ($status ?? '') === 'em-andamento' ? 'active' : '' }}">Em andamento</a>
                <a href="{{ route('reports.index', ['status' => 'concluido']) }}" 
                    class="chip {{ ($status ?? '') === 'concluido' ? 'active' : '' }}">Resolvidos</a>
            </div>
        </div>

        <!-- Grid de relatos -->
        <div class="grid" role="list" aria-label="Lista de relatos">
            @forelse($reports as $report)
            <article class="card {{ $report->status }}" role="listitem" data-status="{{ $report->status }}">
                <img class="thumb"
                src="{{ asset('storage/' . $report->imagem) }}"
                alt="Imagem do relato"
                loading="lazy">

                <div class="body">
                <h3 class="titulo">{{ $report->titulo }}</h3>
                <p class="descricao">{{ Str::limit($report->descricao, 120) }}</p>

                <div class="meta">
                    <span>
                    {{ $report->logradouro ?? 'Local não informado' }}
                    @if($report->bairro)
                        — {{ $report->bairro }}
                    @endif
                    </span>
                    <span class="dot"></span>
                    <time>{{ $report->created_at->format('d/m/Y') }}</time>
                    <span class="dot"></span>
                    <span class="status {{ $report->status }}">{{ ucfirst($report->status) }}</span>
                </div>

                <div class="tags">
                    <span class="tag">Infraestrutura</span>
                </div>

                <div class="footer">
                    @auth('agent')
                        <a class="btn" href="{{ route('reports.show', $report->id) }}">Ver detalhes</a>
                    @endauth

                    @auth('web')
                        <button class="btn apoiar-btn" data-id="{{ $report->id }}">Apoiar</button>
                        <span class="counter">{{ $report->apoios }} apoios</span>

                    @else
                    <button class="btn support-btn-guest" onclick="if(confirm('Você precisa logar como Cidadão para apoiar. Ir para login?')) window.location='{{ route('login.page') }}'">Apoiar</button>
                    <span class="counter">{{ $report->apoios }} apoios</span>
                    @endauth

                </div>
            </article>
            @empty
            <p class="no-reports">Nenhum relato encontrado.</p>
            @endforelse
        </div>

        <!-- Paginação -->
        @if ($reports->hasPages())
        <nav class="pagination" role="navigation" aria-label="Paginação">
            {{-- Botão anterior --}}
            @if ($reports->onFirstPage())
                <span class="page-link disabled">&laquo;</span>
            @else
                <a href="{{ $reports->previousPageUrl() }}" class="page-link">&laquo;</a>
            @endif

            {{-- Números das páginas --}}
            @foreach ($reports->getUrlRange(1, $reports->lastPage()) as $page => $url)
                @if ($page == $reports->currentPage())
                    <span class="page-link active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Botão próximo --}}
            @if ($reports->hasMorePages())
                <a href="{{ $reports->nextPageUrl() }}" class="page-link">&raquo;</a>
            @else
                <span class="page-link disabled">&raquo;</span>
            @endif
        </nav>
        @endif

        </section>
    </main>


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

        // Filtros de relatos
        document.addEventListener('DOMContentLoaded', () => {
        const buttons = document.querySelectorAll('.filters .chip');
        const cards = document.querySelectorAll('.relatos .card');

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove o "ativo" anterior e adiciona no clicado
                buttons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                const filtro = button.dataset.status;

                cards.forEach(card => {
                    const status = card.dataset.status;
                    
                    if (filtro === 'todos' || filtro === status) {
                        card.style.display = 'block';
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        setTimeout(() => card.style.display = 'none', 200);
                    }
                });
            });
        });
    });


        // Botões de apoio
        document.querySelectorAll('.apoiar-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.dataset.id;

                try {
                    const res = await fetch(`/reports/${id}/apoiar`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });

                    const data = await res.json();

                    if (data.success) {
                        const counter = btn.nextElementSibling;
                        counter.textContent = `${data.apoios} apoios`;
                        btn.disabled = true;
                        btn.textContent = 'Apoiado';
                    } else {
                        alert(data.message || 'Você já apoiou este relato.');
                    }

                } catch (error) {
                    console.error('Erro ao enviar apoio:', error);
                    alert('Erro ao enviar apoio.');
                }
            });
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
