<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatos</title>
    <link href="{{url('assets/css/relatos.css')}}" rel="stylesheet"/>
</head>
<body>
  <!-- HEADER -->
  <header class="header">
      <div class="logo">
          <img src="{{url ('assets/img/logo.png')}}" alt="Mapa de SP">
          <span>ReparaSP</span>
      </div>

        <nav class="nav-links">
            <a href="http://localhost:8000/web/index">Home</a>
            <a href="http://localhost:8000/web/relatos" class="active">Relatos</a>
            <a href="http://localhost:8000/web/relatar">Relatar</a>
            <a href="http://localhost:8000/web/sobre">Sobre</a>
        </nav>


        <div class="auth-buttons">
            <a href="http://localhost:8000/web/login" class="btn white">Iniciar Sessão</a>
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
    <!-- CARD 1 -->
    <article class="card" role="listitem">
      <img class="thumb" src="https://images.unsplash.com/photo-1754486994697-78fe54370bf7?q=80&w=1150&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Buraco em via urbana" loading="lazy">
      <div class="body">
        <h3 class="title">Buraco grande na Rua Joaquim Nabuco</h3>
        <p class="desc">Buraco abriu após chuvas fortes. Risco para ciclistas e motos. Precisa de operação tapa-buraco e sinalização.</p>
        <div class="meta">
          <span>Vila Mariana</span><span class="dot"></span><time datetime="2025-08-10">10 ago 2025</time><span class="dot"></span><span class="status" data-level="alta">Prioridade alta</span>
        </div>
        <div class="tags"><span class="tag">Pavimentação</span><span class="tag">Segurança</span></div>
        <div class="footer">
          <a class="btn" href="#">Ver detalhes</a>
          <span class="counter">12 fotos • 34 apoios</span>
        </div>
      </div>
    </article>

    <!-- CARD 2 -->
    <article class="card" role="listitem">
      <img class="thumb" src="https://images.unsplash.com/photo-1603032678140-faeae4d6aee5?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Iluminação pública apagada" loading="lazy">
      <div class="body">
        <h3 class="title">Poste sem iluminação na Av. Itaquera</h3>
        <p class="desc">Trecho fica completamente escuro após as 19h. Solicitação já enviada à concessionária.</p>
        <div class="meta">
          <span>Itaquera</span><span class="dot"></span><time datetime="2025-08-06">06 ago 2025</time><span class="dot"></span><span class="status" data-level="media">Prioridade média</span>
        </div>
        <div class="tags"><span class="tag">Iluminação</span><span class="tag">Segurança</span></div>
        <div class="footer">
          <a class="btn" href="#">Ver detalhes</a>
          <span class="counter">4 fotos • 18 apoios</span>
        </div>
      </div>
    </article>

    <!-- CARD 3 -->
    <article class="card" role="listitem">
      <img class="thumb" src="https://plus.unsplash.com/premium_photo-1675876507654-69fd1618a1cd?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Calçada quebrada" loading="lazy">
      <div class="body">
        <h3 class="title">Calçada quebrada em frente à UBS</h3>
        <p class="desc">Dificulta o acesso de cadeirantes e idosos. Recomendada reconstrução e guia rebaixada.</p>
        <div class="meta">
          <span>Butantã</span><span class="dot"></span><time datetime="2025-08-01">01 ago 2025</time><span class="dot"></span><span class="status" data-level="baixa">Prioridade baixa</span>
        </div>
        <div class="tags"><span class="tag">Acessibilidade</span><span class="tag">Calçada</span></div>
        <div class="footer">
          <a class="btn" href="#">Ver detalhes</a>
          <span class="counter">2 fotos • 9 apoios</span>
        </div>
      </div>
    </article>

    <!-- CARD 4 -->
    <article class="card" role="listitem">
      <img class="thumb" src="https://images.unsplash.com/photo-1631521483962-1a3fb3741efe?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Sinalização desgastada" loading="lazy">
      <div class="body">
        <h3 class="title">Faixa de pedestres apagada</h3>
        <p class="desc">Próximo a escola municipal. Pintura apagada reduz a segurança na travessia.</p>
        <div class="meta">
          <span>Mooca</span><span class="dot"></span><time datetime="2025-07-28">28 jul 2025</time><span class="dot"></span><span class="status" data-level="media">Prioridade média</span>
        </div>
        <div class="tags"><span class="tag">Sinalização</span></div>
        <div class="footer">
          <a class="btn" href="#">Ver detalhes</a>
          <span class="counter">1 foto • 7 apoios</span>
        </div>
      </div>
    </article>

    <!-- CARD 5 -->
    <article class="card" role="listitem">
      <img class="thumb" src="https://images.unsplash.com/photo-1587298225091-e7d491a77594?q=80&w=1122&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Bueiro entupido" loading="lazy">
      <div class="body">
        <h3 class="title">Bueiro entupido – risco de alagamento</h3>
        <p class="desc">Acúmulo de água em dias de chuva. Precisa de limpeza e grade protetora.</p>
        <div class="meta">
          <span>Penha</span><span class="dot"></span><time datetime="2025-08-12">12 ago 2025</time><span class="dot"></span><span class="status" data-level="alta">Prioridade alta</span>
        </div>
        <div class="tags"><span class="tag">Drenagem</span><span class="tag">Chuvas</span></div>
        <div class="footer">
          <a class="btn" href="#">Ver detalhes</a>
          <span class="counter">6 fotos • 21 apoios</span>
        </div>
      </div>
    </article>

    <!-- CARD 6 -->
    <article class="card" role="listitem">
      <img class="thumb" src="https://images.unsplash.com/photo-1636229150526-8abf68b4935a?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Ponte com corrosão" loading="lazy">
      <div class="body">
        <h3 class="title">Corrosão em estrutura de ponte</h3>
        <p class="desc">Barreiras metálicas enferrujadas. Solicitar inspeção estrutural e manutenção preventiva.</p>
        <div class="meta">
          <span>Santana</span><span class="dot"></span><time datetime="2025-07-19">19 jul 2025</time><span class="dot"></span><span class="status" data-level="media">Prioridade média</span>
        </div>
        <div class="tags"><span class="tag">Ponte</span><span class="tag">Manutenção</span></div>
        <div class="footer">
          <a class="btn" href="#">Ver detalhes</a>
          <span class="counter">3 fotos • 11 apoios</span>
        </div>
      </div>
    </article>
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
            <a href="http://localhost:8000/web/index">Home</a>
            <a href="http://localhost:8000/web/relatos" class="active">Relatos</a>
            <a href="http://localhost:8000/web/relatar">Relatar</a>
            <a href="http://localhost:8000/web/sobre">Sobre</a>
        </nav>

        <div class="footer-copy">
            Copyright © Etec Carapicuíba, todos os direitos reservados
        </div>
    </footer>

</body>
</html>
