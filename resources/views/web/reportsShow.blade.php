<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalhes do Relato - {{ $report->titulo }}</title>
  <link href="https://reparasp.up.railway.app/assets/css/reportsShow.css" rel="stylesheet"/>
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
            <div class="user-menu mobile-only">
                <a href="{{ route('reports.my') }}" class="btn white">Meus Relatos</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn red">Sair</button>
                </form>
            </div>
        @endauth

        @auth('agent')
            <div class="user-menu mobile-only">
                <a href="{{ route('dashboard') }}" class="btn white">Dashboard</a>
                <form method="POST" action="{{ route('agent.logout') }}">
                    @csrf
                    <button type="submit" class="btn red">Sair</button>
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

  <main class="main-content">
    <section class="detalhes-relato">
      <div class="container">
        <h1 class="titulo">{{ $report->titulo }}</h1>
        <p class="status {{ $report->status }}">
          Status: <strong>{{ ucfirst($report->status) }}</strong>
        </p>

        <div class="imagem-container">
          <img src="{{ asset('storage/' . $report->imagem) }}" alt="Imagem do relato">
        </div>

        <div class="info">
          <p><strong>Descrição:</strong> {{ $report->descricao }}</p>
          <p><strong>Logradouro:</strong> {{ $report->logradouro ?? 'Não informado' }}</p>
          <p><strong>Bairro:</strong> {{ $report->bairro ?? 'Não informado' }}</p>
          <p><strong>Localidade:</strong> {{ $report->localidade ?? 'Não informado' }}</p>
          <p><strong>CEP:</strong> {{ $report->cep ?? 'Não informado' }}</p>
          @if($report->referencia)
            <p><strong>Referência:</strong> {{ $report->referencia }}</p>
          @endif
          <p><strong>Data do Relato:</strong> {{ $report->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="acoes">
          <a href="{{ route('dashboard') }}" class="btn">← Voltar ao Dashboard</a>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
      <div class="footer-left">
          <img src="{{url('assets/img/logo.png')}}" alt="Mapa de SP">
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
          Copyright © Etec Carapicuíba
      </div>
  </footer>
</body>
</html>
