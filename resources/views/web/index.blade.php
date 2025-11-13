<!DOCTYPE html>
<html lang="pt-BR">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   ReparaSP
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://reparasp.up.railway.app/assets/css/index.css" rel="stylesheet"/>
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
        <a href="{{ route('index') }}" class="active">Home</a>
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
                <a href="{{ route('dashboard') }}" class="btn white">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn red">Sair</button>
                </form>
            </div>
        @endauth
    </div>
</header>

  <!-- Main Content -->
  <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>ReparaSP</h1>
                <p>Ajude a melhorar São Paulo! Reporte problemas de infraestrutura urbana de forma rápida, fácil e inteligente. Juntos, construímos uma cidade melhor.</p>
                <a href="{{ route('reports.create') }}" class="cta-button">Começar Agora</a>
            </div>
        </section>

        <!-- Logos Section -->
        <section class="logos">
            <div class="logos-grid">
                <div class="logo-item">
                    <a href="https://github.com">
                        <img src="https://github.githubassets.com/assets/GitHub-Mark-ea2971cee799.png" alt="Logo 1">
                    </a>
                </div>
                <div class="logo-item">
                    <a href="https://instagram.com">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Instagram_logo_2016.svg/120px-Instagram_logo_2016.svg.png" alt="Logo 2"  style="max-width: 50%; max-height: 50%;">
                    </a>
                </div>
                <div class="logo-item">
                    <a href="https://eteccarapicuiba.cps.sp.gov.br/">
                        <img src="{{ url("assets/img/Logo-Etec.png") }}" alt="Logo 3"  style="max-width: 150%; max-height: 100%;">
                    </a>
                </div>
                <div class="logo-item">
                    <a href="https://www.cps.sp.gov.br/">
                        <img src="{{ url("assets/img/Logo_CPS.png") }}" alt="Logo 4"  style="max-width: 110%; max-height: 80%;">
                    </a>
                </div>
            </div>
        </section>

        <!-- Tutorial Section -->
        <section class="tutorial" id="tutorial">
            <div class="tutorial-container">
                <h2>Como Funciona?</h2>
                <p class="tutorial-subtitle">Siga esses passos simples para reportar problemas em sua cidade</p>
                
                <div class="steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <h3>Identifique o Problema</h3>
                        <div class="step-image">
                            <img src="https://s2-g1.glbimg.com/pG0doBRpzGLuYOpZuS1Q6ExEAmY=/0x0:1700x1065/984x0/smart/filters:strip_icc()/i.s3.glbimg.com/v1/AUTH_59edd422c0c84a879bd37670ae4f538a/internal_photos/bs/2018/U/g/UbZ9sdSCaMMbIDUaTa9g/homem-no-buraco1.jpg" alt="Imagem de Tutorial 1">
                        </div>
                        <p>Encontrou um buraco na rua, iluminação quebrada, lixo acumulado ou outro problema? Tire uma foto clara do local.</p>
                    </div>

                    <div class="step">
                        <div class="step-number">2</div>
                        <h3>Acesse a Plataforma</h3>
                        <div class="step-image">
                            <img src="https://thumbs.dreamstime.com/b/pessoa-acessando-p%C3%A1gina-fgts-salvador-bahia-brasil-de-dezembro-com-telefone-celular-tentando-acessar-na-caixa-econ%C3%B4mica-site-204317240.jpg" alt="Imagem de Tutorial 2">
                        </div>
                        <p>Entre na plataforma ReparaSP e faça seu login/cadastro. O processo é simples e intuitivo.</p>
                    </div>

                    <div class="step">
                        <div class="step-number">3</div>
                        <h3>Crie seu relato</h3>
                        <div class="step-image">
                            <img src="https://img.freepik.com/fotos-premium/formulario-de-inscricao-online-para-registro-moderno_31965-280720.jpg?semt=ais_hybrid&w=740&q=80" alt="Imagem de Tutorial 3">
                        </div>
                        <p>Acesse a página de relatar e preencha as informações necessárias.</p>
                    </div>

                    <div class="step">
                        <div class="step-number">4</div>
                        <h3>Envie a Foto</h3>
                        <div class="step-image">
                            <img src="https://img.freepik.com/fotos-premium/homem-feliz-tirando-selfie-andando-na-rua-da-cidade-cara-sorridente-olhando-para-a-camera-do-lado-de-fora_672594-1381.jpg" alt="Imagem de Tutorial 4">
                        </div>
                        <p>Faça o upload da foto do problema. Nossa plataforma aceita diversos formatos de imagem.</p>
                    </div>

                    <div class="step">
                        <div class="step-number">5</div>
                        <h3>Adicione Informações</h3>
                        <div class="step-image">
                            <img src="https://assets-blog.pagseguro.uol.com.br/wp-content/2022/07/emprestar-seu-cartao-de-credito-min.jpg" alt="Imagem de Tutorial 5">
                        </div>
                        <p>Informe a localização exata e adicione uma breve descrição para facilitar a identificação do problema.</p>
                    </div>

                    <div class="step">
                        <div class="step-number">6</div>
                        <h3>Acompanhe o Status</h3>
                        <div class="step-image">
                            <img src="https://www.psicologosberrini.com.br/wp-content/uploads/nomofobia-2.jpg" alt="Imagem de Tutorial 6">
                        </div>
                        <p>Receba atualizações sobre seu reporte e acompanhe quando o problema for encaminhado e resolvido!</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about">
            <div class="about-container">
                <h2>Sobre o Projeto</h2>
                <div class="about-content">
                    <p>O ReparaSP é uma plataforma inovadora desenvolvida para conectar cidadãos e o poder público de forma eficiente e inteligente. Utilizando a tecnologia, agilizamos o processo de identificação e classificação de problemas urbanos em São Paulo.</p>
                    <p>Nossa missão é tornar as cidades mais responsivas às necessidades da população, facilitando o reporte de problemas de infraestrutura e agilizando o processo de manutenção urbana. Cada reporte contribui para uma cidade melhor e mais organizada.</p>
                </div>

                <div class="team">
                    <div class="team-section">
                        <h3>👨‍💻 Desenvolvedores</h3>
                        <ul>
                            <li>Hudson Holanda</li>
                            <li>Gabriel Cancio</li>
                            <li>Felipe Figueiredo</li>
                            <li>Cauã Pronestino</li>
                        </ul>
                    </div>

                    <div class="team-section">
                        <h3>🎓 Orientadores</h3>
                        <ul>
                            <li>Prof. Luís Ricardo de Oliveira 1</li>
                            <li>Coord. Wesley Castanha de Lima</li>
                        </ul>
                    </div>
                </div>
            </div>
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
            <a href="{{ route('index') }}" class="active">Home</a>
            <a href="{{ route('reports.index') }}">Relatos</a>
            @if(!auth('agent')->check())
            <a href="{{ route('reports.create') }}">Relatar</a>
            @endif
            <a href="{{ route('sobre') }}">Sobre</a>
        </nav>

        <div class="footer-copy">
            Copyright © Equipe ReparaSP, todos os direitos reservados
        </div>
    </footer>
 </body>
</html>
