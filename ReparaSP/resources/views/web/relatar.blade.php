<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatar</title>
    <link href="{{url('assets/css/relatar.css')}}" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body class="flex flex-col min-h-screen">

  <!-- HEADER -->
  <header class="header">
      <div class="logo">
          <img src="{{url ('assets/img/logo.png')}}" alt="Mapa de SP">
          <span>ReparaSP</span>
      </div>

        <nav class="nav-links">
            <a href="http://localhost:8000/web/index">Home</a>
            <a href="http://localhost:8000/web/relatos">Relatos</a>
            <a href="http://localhost:8000/web/relatar" class="active">Relatar</a>
            <a href="http://localhost:8000/web/sobre">Sobre</a>
        </nav>


        <div class="auth-buttons">
    @guest
        <a href="{{ route('login.page') }}" class="btn white">Iniciar Sessão</a>
    @endguest

    @auth
        <div class="user-menu">
            <img src="{{ url('assets/img/user-icon.png') }}" class="profile-icon" alt="Perfil">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn white"><a href="{{ route('reports.my') }}">Meus Relatos</a></button>
                <button type="submit" class="btn red">Sair</button>
            </form>
        </div>
    @endauth
</div>
    </header>

  <!-- Conteúdo Principal -->
  <main class="main-content">
      <div class="container">
          <h1>Criar Relato</h1>

          <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="relato-form">
              @csrf

              <!-- Título -->
              <div class="form-group">
                  <label>
                      Título do Relato:
                      <input type="text" name="titulo" id="titulo" placeholder="Ex: Buraco na rua..." maxlength="64" required
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:18rem;">
                  </label>
              </div>

              <!-- Descrição -->
              <div class="form-group">
                  <label for="descricao">Descrição:</label>
                  <textarea name="descricao" id="descricao" rows="4" placeholder="Descreva o problema..." required></textarea>
              </div>

              <!-- CEP e Complemento -->
              <div class="form-group">
                  <label>
                      CEP:
                      <input type="text" id="cep" name="cep" placeholder="00000000" maxlength="8" required
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:5.5rem;">
                      <span id="cep-error" style="color:red;font-size:12px;display:none;">Formato inválido</span>
                  </label>

                  <label>
                      Referência (Opcional):
                      <input type="text" name="referencia" id="referencia" placeholder="Ex: Próximo ao mercado..." maxlength="64"
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:15rem;">
                  </label>

                  <!-- Campos ocultos preenchidos pelo ViaCEP -->
                  <input type="hidden" name="logradouro" id="endereco">
                  <input type="hidden" name="complemento" id="complemento">
                  <input type="hidden" name="bairro" id="bairro">
                  <input type="hidden" name="localidade" id="cidade">
              </div>

              <!-- Upload da imagem -->
              <div class="form-group">
                  <label for="foto">Upload da Foto:</label>
                  <input type="file" name="imagem" id="foto" accept="image/*" required>
              </div>

              <button type="submit" class="btn-submit">Enviar Relato</button>
          </form>
      </div>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
      <div class="footer-left">
          <img src="{{url('assets/img/logo.png')}}" alt="Mapa de SP">
          <span class="footer-title">ReparaSP</span>
          <span class="footer-email">suporte01@gmail.com</span>
          <span class="footer-phone">+55 11 4002 8922</span>
      </div>

      <nav class="nav-links">
          <a href="{{ url('/web/index') }}">Home</a>
          <a href="{{ url('/web/relatos') }}">Relatos</a>
          <a href="{{ url('/web/relatar') }}" class="active">Relatar</a>
          <a href="{{ url('/web/sobre') }}">Sobre</a>
      </nav>

      <div class="footer-copy">
          Copyright © Etec Carapicuíba
      </div>
  </footer>

  <!-- SCRIPT CEP ViaCEP
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const cepInput = document.getElementById('cep');
    const form = document.querySelector('.relato-form');

    let cepDataLoaded = false;

    cepInput.addEventListener('blur', function() {
        const cep = this.value.replace(/\D/g, '');
        if(cep.length === 8){
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(res => res.json())
                .then(data => {
                    if(!data.erro){
                        document.getElementById('logradouro').value = data.logradouro;
                        document.getElementById('complemento').value = data.complemento;
                        document.getElementById('bairro').value = data.bairro;
                        document.getElementById('localidade').value = data.localidade;
                        cepDataLoaded = true; // dados carregados
                    } else {
                        alert('CEP não encontrado.');
                        cepDataLoaded = false;
                    }
                });
        }
    });

    form.addEventListener('submit', function(e){
        if(!cepDataLoaded){
            e.preventDefault();
            alert('Aguarde o carregamento do endereço pelo CEP antes de enviar.');
        }
    });
});

  </script>-->

</body>
</html>
