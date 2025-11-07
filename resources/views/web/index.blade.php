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
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn red">Sair</button>
                </form>
            </div>
        @endauth
    </div>
</header>

  <!-- Main Content -->
  <main class="grow container mx-auto py-8 px-6">
    <section>
        <div class="grid md:grid-cols-2 gap-8 mb-14">
            <div>
             <h1 class="text-3xl font-bold mb-12">
                Relatos de infraestrutura para um futuro melhor!
             </h1>

             <p class="mb-10">
                Juntos podemos melhorar a infraestrutura das cidades. Relate os problemas que você encontra no dia a dia, como buracos nas ruas, iluminação precária, calçadas danificadas ou sinalização ausente,
                e ajude a transformar esses relatos em ações concretas que beneficiem toda a comunidade. <br> <br> Ao compartilhar essas informações, você contribui para tornar sua cidade mais segura, funcional e acessível
                para todos. Acreditamos que cada voz tem poder e que, unindo tecnologia e participação cidadã, é possível gerar mudanças reais nos espaços urbanos.
             </p>



            <button style="box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);" class="bg-[#FF9B54] text-white font-semibold text-sm rounded-full px-10 py-4 w-max shadow-lg hover:brightness-90 transition self-center md:self-start mb-14" onclick="window.location.href='https://reparasp.up.railway.app/web/relatar'">
                Comece a Relatar
               </button>



            </div>
            <div class="max-w-lg w-full rounded-lg overflow-hidden shadow-lg">
                <img alt="Imagem de infraestrutura urbana com prédios antigos e água refletida em primeiro plano" class="w-full h-auto rounded-lg object-cover" height="350"
                src="https://storage.googleapis.com/a1aa/image/f60cc91e-d7f7-4795-6d65-e32cc5ac0be0.jpg" width="600"/>

            </div>
            </div>

            <div class="flex justify-center items-center space-x-20 py-6 mb-14">


    <!-- Instagram logo -->
    <img
      src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg"
      alt="Black Instagram logo icon on white background"
      class="w-50 h-25 object-contain"
      width="60"
      height="40"
    />
    <!-- GitHub logo -->
    <img
      src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png"
      alt="Black GitHub logo icon on white background"
      class="w-50 h-25 object-contain"
      width="80"
      height="40"
    />
    <!-- Centro Paula Souza logo -->
    <img
      src="{{url ('assets/img/Logo_CPS.png')}}"
      alt="Red CPS logo with text Centro Paula Souza below on white background"
      class="w-50 h-25 object-contain"
      width="120"
      height="60"
    />
    <!-- Etec logo -->
    <img
      src="{{url ('assets/img/Logo-Etec.png')}}"
      alt="Etec logo with stylized T and text Escola Técnica Estadual on white background"
      class="w-50 h-25 object-contain"
      width="160"
      height="80"
    />
  </div>




    <h1 class="text-center font-bold text-xl mb-14">
    <i class="fas fa-lightbulb mr-2"></i>
    Relate seu problema em poucos passos!
   </h1>
   <section class="flex flex-col md:flex-row md:items-start md:space-x-8 mb-12">
    <img src ="{{url ('assets/img/Instrução1.png')}}" width="700"/>
    <div class="md:flex-1">
     <h3 class="font-bold text-lg mb-3">
      1°Passo
     </h3>
     <p class="text-sm leading-tight">
      Na parte superior de nosso site acesse relatar.
     </p>
    </div>
   </section>
   <section class="flex flex-col md:flex-row md:items-start md:space-x-8 mb-12">
    <div class="md:flex-1 mb-4 md:mb-0">
     <h2 class="font-bold text-lg mb-3">
      2°Passo
     </h2>
     <p class="text-sm leading-tight">
      Você será direcionado para esta pagina onde deve apresentar o Problema, CEP e numero do local,<br> e por fim apresentar uma imagem para que saibamos que nâo se trata de uma denúncia falsa.
     </p>
    </div>
     <img src ="{{url ('assets/img/Instrução2.png')}}" width="700"/>   </section>
   <section class="flex flex-col md:flex-row md:items-start md:space-x-8">
     <img src ="{{url ('assets/img/Instrução3.png')}}" width="700"/>    <div class="md:flex-1">
     <h2 class="font-bold text-lg mb-3">
      3°Passo
     </h2>
     <p class="text-sm leading-tight">
      Por fim clique em Enviar Relato, e Pronto sua denúncia foi registrada em nosso Banco de Dados.
     </p>
    </div>
   </section>


   <!-- Div de espaçamento -->
   <div class="flex justify-center items-center mt-12"></div>


    <section class="mb-14 mt-14">
        <h1 class="text-2xl font-bold mb-6">
         Extras:
        </h1>
        <div class="grid md:grid-cols-2 gap-8">
        <div>
         <h2 class="text-xl font-bold mb-4">
        Objetivo:
         </h2>
         <p class="mb-4">
        Nosso objetivo com o "ReparaSP" é facilitar a comunicação entre órgãos públicos como prefeitura e vereadores e os cidadãos, trazendo a possibilidade dos cidadãos relatarem problemas de infraestrutura e ter suporte nas resoluções.
         </p>
         <p>
        Com isso, melhorar as condições e qualidade das cidades de SP, trazendo progresso pro Principal Estado do Brasil!
         </p>
        </div>
        <div>
         <h2 class="text-xl font-bold mb-4 text-transform: capitalize">
          Quem somos:
         </h2>
         <p class="mb-4">
         Nós somos um grupo de TCC do 3º Desenvolvimento de Sistemas da Etec de Carapicuíba.
         </p>
         <p class="mb-4">
         Somos estudantes de programação sempre buscando melhorar, e buscando trazer uma solução que o Estado precisa!
         </p>
         <p class="mb-4">
        Integrantes: Cauã Miguel, Felipe Mangueira, Gabriel Farias, Hudson Yure da Silva Holanda.
         </p>
         <p>
         Coordenador/Orientador: Wesley Castanha Lima, Luís Ricardo de Oliveira.
         </p>
        </div>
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
            <img src="{{url ('assets/img/logo.png')}}" alt="Mapa de SP">
            <span class="footer-title">ReparaSP</span>
            <span class="footer-email">suporte01@gmail.com</span>
            <span class="footer-phone">+55 11 4002 8922</span>
        </div>

        <nav class="nav-links">
            <a href="https://reparasp.up.railway.app/" class="active">Home</a>
            <a href="https://reparasp.up.railway.app/web/relatos">Relatos</a>
            <a href="https://reparasp.up.railway.app/web/relatar">Relatar</a>
            <a href="https://reparasp.up.railway.app/web/sobre">Sobre</a>
        </nav>

        <div class="footer-copy">
            Copyright © Equipe ReparaSP, todos os direitos reservados
        </div>
    </footer>
 </body>
</html>
