<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatar</title>
    <link href="{{url('assets/css/relatar.css')}}" rel="stylesheet"/>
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
            <a href="http://localhost:8000/web/login" class="btn white">Iniciar Sessão</a>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="main-content">
        <div class="container">
            <h1><i class="fas fa-plus-circle"></i> Criar Relato</h1>

            <form class="relato-form">

                <!-- Campos do formulário -->
                <div class="form-group">
                    <label>
                        Título do Relato:
                        <input type="text"
                        id="titulo"
                        placeholder="Ex: Buraco na rua..."
                        maxlength="64"
                        style="padding: 8px; border: 2px solid #ccc; border-radius: 6px; font-size: 14px; outline: none; width: 18rem;"
                    </label>
                </div>


                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" rows="4" placeholder="Descreva o problema..."></textarea>

                    <label for="endereco">Endereço</label>

                    <label>
                        CEP:
                        <input type="text"
                            id="cep"
                            placeholder="00000-000"
                            maxlength="9"
                            required
                            style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; outline:none; width:5.5rem;">
                        <span id="cep-error" style="color:red;font-size:12px;display:none;">Formato inválido</span>
                    </label>

                    <label>
                        Complemento (Opcional):
                        <input type="text"
                        id="complemento"
                        placeholder="Ex: Número da residência..."
                        maxlength="64"
                        style="padding: 8px; border: 2px solid #ccc; border-radius: 6px; font-size: 14px; outline: none; width: 15rem;"
                    </label>
                </div>



                <script>
                (function(){
                    const cepInput = document.getElementById("cep");
                    const cepError = document.getElementById("cep-error");
                    const cepRegex = /^\d{5}-\d{3}$/;

                    cepInput.addEventListener("input", function() {
                        let value = this.value.replace(/\D/g, "");
                        if (value.length > 5) {
                            value = value.replace(/(\d{5})(\d)/, "$1-$2");
                        }
                        this.value = value;

                        if (this.value.length === 9) {
                            if (cepRegex.test(this.value)) {
                                this.style.borderColor = "green";
                                cepError.style.display = "none";
                            } else {
                                this.style.borderColor = "red";
                                cepError.style.display = "inline";
                            }
                        } else {
                            this.style.borderColor = "#ccc";
                            cepError.style.display = "none";
                        }
                    });
                })();
                </script>


                <div class="form-group">
                    <label for="foto">Upload da Foto</label>
                    <input type="file" id="foto" accept="image/*">
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Enviar Relato
                </button>
            </form>
        </div>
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
            <a href="http://localhost:8000/web/index">Home</a>
            <a href="http://localhost:8000/web/relatos">Relatos</a>
            <a href="http://localhost:8000/web/relatar" class="active">Relatar</a>
            <a href="http://localhost:8000/web/sobre">Sobre</a>
        </nav>


        <div class="footer-copy">
            Copyright © Etec Carapicuíba, todos os direitos reservados
        </div>
    </footer>

</body>
</html>
