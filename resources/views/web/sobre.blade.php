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
          <img src="{{url ('assets/img/logo.png')}}" alt="Mapa de SP">
          <span>ReparaSP</span>
      </div>

        <nav class="nav-links">
            <a href="https://reparasp.up.railway.app/web/index">Home</a>
            <a href="https://reparasp.up.railway.app/web/relatos">Relatos</a>
            <a href="https://reparasp.up.railway.app/web/relatar">Relatar</a>
            <a href="https://reparasp.up.railway.app/web/sobre"  class="active">Sobre</a>
        </nav>

        <div class="auth-buttons">
    @guest
        <a href="{{ route('login.page') }}" class="btn white">Iniciar Sessão</a>
    @endguest

    @auth
        <div class="user-menu">
            <img src="{{ url('assets/img/user-icon.png') }}" class="profile-icon" alt="Perfil">
            <button class="btn white"><a href="{{ route('reports.my') }}">Meus Relatos</a></button>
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
  </main>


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
            <a href="https://reparasp.up.railway.app/web/sobre"  class="active">Sobre</a>
        </nav>

        <div class="footer-copy">
            Copyright © Etec Carapicuíba, todos os direitos reservados
        </div>
    </footer>

</body>
</html>
