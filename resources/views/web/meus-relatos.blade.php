<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Relatos</title>
    <link href="https://reparasp.up.railway.app/assets/css/relatos.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body>
  <!-- HEADER -->
  <header class="header">
      <div class="logo">
          <img src="{{url ('assets/img/logo.png')}}" alt="Mapa de SP">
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
                    <button class="btn white"><a href="{{ route('reports.my') }}" class="active">Meus Relatos</a></button>
                    <form method="POST" action="{{ route('logout') }}">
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
                    <a class="btn" href="#">Ver detalhes</a>

                    <!-- Botão Editar -->
                    <a class="btn yellow" style="background-color: #f59e0b;"
                    href="{{ route('reports.edit', $report->id) }}">
                        Editar
                    </a>

                    <!-- Botão Excluir -->
                    <form action="{{ route('reports.destroy', $report->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn red_" style="background-color: #e63946;"
                                onclick="return confirm('Tem certeza que deseja excluir este relato?')">
                            Excluir
                        </button>
                    </form>
                </div>

            </div>
        </article>
    @empty
        <p>Você ainda não criou nenhum relato.</p>
    @endforelse
</div>

</section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-left">
            <img src="{{url ('assets/img/logo.png')}}" alt="Mapa de SP">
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
            Copyright © Etec Carapicuíba, todos os direitos reservados
        </div>
    </footer>

</body>
</html>
