<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Relato</title>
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
            <a href="http://localhost:8000/web/relatar">Relatar</a>
            <a href="http://localhost:8000/web/sobre">Sobre</a>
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

    <!-- MAIN -->
    <main class="form-container">
        <h2>Editar Relato</h2>

        <!-- Exibe erros -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reports.update', $report->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $report->titulo) }}" required>

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" required>{{ old('descricao', $report->descricao) }}</textarea>

            <label for="cep">CEP</label>
            <input type="text" id="cep" name="cep" value="{{ old('cep', $report->cep) }}" required>

            <label for="referencia">Referência</label>
            <input type="text" id="referencia" name="referencia" value="{{ old('referencia', $report->referencia) }}">

            <label for="imagem">Imagem</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">

            @if($report->imagem)
                <p>Imagem atual:</p>
                <img src="{{ asset('storage/' . $report->imagem) }}" alt="Imagem do relato" width="200">
            @endif

            <button type="submit" class="btn">Salvar Alterações</button>
        </form>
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

</body>
</html>
