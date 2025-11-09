<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://reparasp.up.railway.app/assets/css/agent-login.css">
    <title>Área do Agente Político</title>
</head>

<body>

    <div class="container" id="container">
        <!-- CADASTRO (SIGN UP) -->
        <div class="form-container sign-up">
            <form method="POST" action="{{ route('agent.auth') }}">
                @csrf
                <h1>Criar Conta de Agente</h1>
                <span>Use seu e-mail institucional</span>
                <input type="text" name="name" placeholder="Nome completo" required>
                <input type="email" name="email" placeholder="E-mail" required>
                <input type="password" name="password" placeholder="Senha" required>
                <button type="submit" name="register">Cadastrar</button>
            </form>
        </div>

        <!-- LOGIN (SIGN IN) -->
        <div class="form-container sign-in">
            <form method="POST" action="{{ route('agent.auth') }}">
                @csrf
                <h1>Login do Agente</h1>
                <span>Entre com seu e-mail e senha</span>
                <input type="email" name="email" placeholder="E-mail" required>
                <input type="password" name="password" placeholder="Senha" required>
                <a href="#">Esqueceu sua senha?</a>
                <button type="submit" name="login">Entrar</button>
            </form>
        </div>

        <!-- TOGGLE -->
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Bem-vindo, Agente!</h1>
                    <p>Insira seus dados para acessar o painel de gestão de infraestrutura</p>
                    <button class="hidden" id="login">Entrar</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Se junte à Rede!</h1>
                    <p>Crie sua conta de agente político e ajude a monitorar a infraestrutura da cidade</p>
                    <button class="hidden" id="register">Cadastrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de alternância -->
    <script>
        const container = document.getElementById('container');
        const registerBtn = document.getElementById('register');
        const loginBtn = document.getElementById('login');

        registerBtn.addEventListener('click', () => {
            container.classList.add("active");
        });

        loginBtn.addEventListener('click', () => {
            container.classList.remove("active");
        });
    </script>

</body>
</html>
