<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre</title>
    <link href="https://reparasp.up.railway.app/assets/css/sobre.css" rel="stylesheet"/>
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
        <a href="{{ route('sobre') }}" class="active">Sobre</a>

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

    <!-- Main Content -->
    <main>
    <!-- Apresentação -->
    <section class="section">
      <h2>O que é o ReparaSP?</h2>
      <p>
        O ReparaSP é uma plataforma colaborativa desenvolvida para aproximar os cidadãos dos órgãos públicos,
        permitindo o relato de problemas de infraestrutura em São Paulo e apoiando a resolução desses desafios.
      </p>
    </section>

    <!-- Missão e visão -->
    <section class="section">
      <h2>Missão e Visão</h2>
      <p><strong>Missão:</strong> Facilitar a comunicação entre cidadãos e gestores públicos, tornando os processos mais ágeis e transparentes.</p>
      <p><strong>Visão:</strong> Contribuir para cidades mais organizadas, inclusivas e sustentáveis.</p>
    </section>

    <!-- O Problema -->
    <section class="section">
      <h2>O problema que queremos resolver</h2>
      <p>
        Buracos nas ruas, falta de iluminação pública, problemas de saneamento e outras falhas de infraestrutura
        impactam a qualidade de vida das pessoas diariamente. O ReparaSP nasce para dar voz ao cidadão e
        oferecer dados organizados aos órgãos responsáveis.
      </p>
    </section>

    <!-- Como funciona -->
    <section class="section">
      <h2>Como funciona?</h2>
      <ol>
        <li>O cidadão registra um relato no site.</li>
        <li>O sistema organiza os relatos por categoria e local.</li>
        <li>Os órgãos públicos têm acesso a um painel com as informações.</li>
        <li>O acompanhamento da resolução é disponibilizado para todos.</li>
      </ol>
    </section>

    <!-- Quem somos -->
    <section class="section">
      <h2>Quem somos</h2>
      <p>
        Somos estudantes do curso técnico em Desenvolvimento de Sistemas da Etec de Carapicuíba, comprometidos em usar
        a tecnologia para resolver problemas reais do nosso estado.
      </p>
      <p><strong>Integrantes:</strong> Cauã Miguel, Felipe Mangueira, Gabriel Farias, Hudson Yure da Silva Holanda.</p>
      <p><strong>Orientadores:</strong> Wesley Castanha Lima, Luís Ricardo de Oliveira.</p>
    </section>

    <!-- Valores -->
    <section class="section">
      <h2>Nossos valores</h2>
      <ul>
        <li>Transparência</li>
        <li>Colaboração</li>
        <li>Inovação</li>
        <li>Responsabilidade social</li>
      </ul>
    </section>

    <!-- ODS -->
    <section class="section">
      <h2>Ligação com a ODS 9.1</h2>
      <p>
        O ReparaSP está alinhado ao Objetivo de Desenvolvimento Sustentável 9.1:
        <em>"Desenvolver infraestrutura de qualidade, confiável, sustentável e resiliente,
        incluindo infraestrutura regional e transfronteiriça, para apoiar o desenvolvimento econômico
        e o bem-estar humano."</em>
      </p>
    </section>

    <!-- Contato -->
    <section class="section">
      <h2>Contato</h2>
      <p>Entre em contato conosco: <a href="mailto:contato@reparasp.com">contato@reparasp.com</a></p>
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
  </main>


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
            <a href="{{ route('sobre') }}" class="active">Sobre</a>
        </nav>

        <div class="footer-copy">
            Copyright © Etec Carapicuíba, todos os direitos reservados
        </div>
    </footer>

</body>
</html>
