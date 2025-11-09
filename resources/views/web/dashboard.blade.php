<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://reparasp.up.railway.app/assets/css/dashboard.css">
    <title>Dashboard - Infraestrutura</title>
</head>
<body>
    <div class="container">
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
        <br>
        <h1>Dashboard de Infraestrutura</h1>
        <p class="subtitle">Gestão de Relatos e Manutenções</p>


        <div class="stats-grid">
            <div class="stat-card pendente">
                <h3>Pendentes</h3>
                <div class="stat-value" id="stat-pendente">
                    <!-- PHP: ?php echo $totalPendentes; ?> -->
                    23
                </div>
            </div>
            <div class="stat-card em-andamento">
                <h3>Em Andamento</h3>
                <div class="stat-value" id="stat-andamento">
                    <!-- PHP: ?php echo $totalAndamento; ?> -->
                    15
                </div>
            </div>
            <div class="stat-card concluido">
                <h3>Concluídos (mês)</h3>
                <div class="stat-value" id="stat-concluido">
                    <!-- PHP: ?php echo $totalConcluidos; ?> -->
                    87
                </div>
            </div>
            <div class="stat-card urgente">
                <h3>Urgentes</h3>
                <div class="stat-value" id="stat-urgente">
                    <!-- PHP: ?php echo $totalUrgentes; ?> -->
                    5
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="card">
                <h2>📋 Relatos Recentes</h2>
                <div class="filters">
                    <button class="filter-btn active" onclick="filtrarRelatos('todos')">Todos</button>
                    <button class="filter-btn" onclick="filtrarRelatos('pendente')">Pendentes</button>
                    <button class="filter-btn" onclick="filtrarRelatos('em-andamento')">Em Andamento</button>
                    <button class="filter-btn" onclick="filtrarRelatos('concluido')">Concluídos</button>
                </div>
                <div id="lista-relatos">
                    <!-- PHP LOOP AQUI:
                    ?php foreach($relatos as $relato): ?>
                        <div class="relato-item ?php echo $relato['status']; ?>">
                            <div class="relato-header">
                                <span class="relato-id">?php echo $relato['id']; ?></span>
                                <span class="status-badge ?php echo $relato['status']; ?>">
                                    ?php echo ucfirst($relato['status']); ?>
                                </span>
                            </div>
                            <div class="relato-desc">?php echo $relato['descricao']; ?></div>
                            <div class="relato-meta">
                                <span> ?php echo $relato['local']; ?></span>
                                <span> ?php echo date('d/m/Y', strtotime($relato['data'])); ?></span>
                                <span> ?php echo $relato['categoria']; ?></span>
                            </div>
                        </div>
                    ?php endforeach; ?>
                    -->
                </div>
            </div>

            <div>
                <div class="card" style="margin-bottom: 25px;">
                    <h2>Prioridade Alta</h2>
                    <ul class="prioridade-lista" id="lista-prioridades">
                        <!-- PHP LOOP AQUI:
                        ?php foreach($relatosUrgentes as $urgente): ?>
                            <li class="prioridade-item">
                                <div class="info">
                                    <div class="titulo">?php echo $urgente['descricao']; ?></div>
                                    <div class="local">?php echo $urgente['local']; ?></div>
                                </div>
                                <span class="urgencia-badge">URGENTE</span>
                            </li>
                        ?php endforeach; ?>
                        -->
                    </ul>
                </div>

                <div class="card">
                    <h2>Relatos por Categoria</h2>
                    <div class="chart-container" id="chart">
                        <!-- PHP: Gerar gráfico com dados do banco -->
                    </div>
                </div>
            </div>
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


        // DADOS DE EXEMPLO - Substituir por dados do PHP/banco
        // No PHP, você pode fazer: const relatos = ?php echo json_encode($relatosDoBanco); ?>;
        
        const relatos = [
            { id: 'INF-2024-001', desc: 'Vazamento de água no prédio A', status: 'em-andamento', local: 'Prédio A - 2º andar', data: '28/10/2024', categoria: 'Hidráulica', urgente: true },
            { id: 'INF-2024-002', desc: 'Lâmpadas queimadas no corredor', status: 'pendente', local: 'Prédio B - Térreo', data: '29/10/2024', categoria: 'Elétrica', urgente: false },
            { id: 'INF-2024-003', desc: 'Porta com fechadura quebrada', status: 'pendente', local: 'Sala 305', data: '30/10/2024', categoria: 'Estrutura', urgente: false },
            { id: 'INF-2024-004', desc: 'Ar condicionado não funciona', status: 'em-andamento', local: 'Auditório', data: '27/10/2024', categoria: 'Climatização', urgente: true },
            { id: 'INF-2024-005', desc: 'Pintura descascada na parede', status: 'pendente', local: 'Recepção', data: '31/10/2024', categoria: 'Pintura', urgente: false },
            { id: 'INF-2024-006', desc: 'Infiltração no teto', status: 'em-andamento', local: 'Biblioteca', data: '26/10/2024', categoria: 'Hidráulica', urgente: true },
            { id: 'INF-2024-007', desc: 'Tomadas sem energia', status: 'concluido', local: 'Laboratório 2', data: '25/10/2024', categoria: 'Elétrica', urgente: false },
            { id: 'INF-2024-008', desc: 'Vidro trincado na janela', status: 'pendente', local: 'Sala 101', data: '30/10/2024', categoria: 'Estrutura', urgente: true }
        ];

        // PHP: const categorias = ?php echo json_encode($categoriasDoBanco); ?>;
        const categorias = {
            'Hidráulica': 12,
            'Elétrica': 18,
            'Estrutura': 8,
            'Climatização': 15,
            'Pintura': 6
        };

        function renderizarRelatos(filtro = 'todos') {
            const lista = document.getElementById('lista-relatos');
            const relatosFiltrados = filtro === 'todos' 
                ? relatos 
                : relatos.filter(r => r.status === filtro);

            lista.innerHTML = relatosFiltrados.map(relato => `
                <div class="relato-item ${relato.status}">
                    <div class="relato-header">
                        <span class="relato-id">${relato.id}</span>
                        <span class="status-badge ${relato.status}">
                            ${relato.status === 'pendente' ? 'Pendente' : 
                              relato.status === 'em-andamento' ? 'Em Andamento' : 'Concluído'}
                        </span>
                    </div>
                    <div class="relato-desc">${relato.desc}</div>
                    <div class="relato-meta">
                        <span> ${relato.local}</span>
                        <span> ${relato.data}</span>
                        <span> ${relato.categoria}</span>
                    </div>
                </div>
            `).join('');
        }

        function renderizarPrioridades() {
            const lista = document.getElementById('lista-prioridades');
            const urgentes = relatos.filter(r => r.urgente && r.status !== 'concluido');

            lista.innerHTML = urgentes.map(relato => `
                <li class="prioridade-item">
                    <div class="info">
                        <div class="titulo">${relato.desc}</div>
                        <div class="local">${relato.local}</div>
                    </div>
                    <span class="urgencia-badge">URGENTE</span>
                </li>
            `).join('');
        }

        function renderizarGrafico() {
            const chart = document.getElementById('chart');
            const maxValor = Math.max(...Object.values(categorias));

            chart.innerHTML = Object.entries(categorias).map(([cat, valor]) => {
                const altura = (valor / maxValor) * 180;
                return `
                    <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                        <div class="chart-bar" style="height: ${altura}px;">
                            <div class="chart-value">${valor}</div>
                        </div>
                        <div class="chart-label">${cat}</div>
                    </div>
                `;
            }).join('');
        }

        function filtrarRelatos(filtro) {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            renderizarRelatos(filtro);
        }

        // Inicializar o dashboard
        renderizarRelatos();
        renderizarPrioridades();
        renderizarGrafico();

        /* 
        ===============================================
        EXEMPLO DE INTEGRAÇÃO PHP
        ===============================================
        
        Para usar com banco de dados, substitua os arrays JavaScript por:
        
        const relatos = ?php echo json_encode($relatosDoBanco); ?>;
        const categorias = ?php echo json_encode($categoriasDoBanco); ?>;
        
        Exemplo de query SQL:
        
        // Buscar relatos
        $sql = "SELECT id, descricao, status, local, data, categoria, urgente 
                FROM relatos 
                ORDER BY data DESC 
                LIMIT 20";
        $relatos = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        
        // Estatísticas
        $totalPendentes = $pdo->query("SELECT COUNT(*) FROM relatos WHERE status='pendente'")->fetchColumn();
        $totalAndamento = $pdo->query("SELECT COUNT(*) FROM relatos WHERE status='em-andamento'")->fetchColumn();
        $totalConcluidos = $pdo->query("SELECT COUNT(*) FROM relatos WHERE status='concluido' AND MONTH(data)=MONTH(NOW())")->fetchColumn();
        $totalUrgentes = $pdo->query("SELECT COUNT(*) FROM relatos WHERE urgente=1 AND status!='concluido'")->fetchColumn();
        
        // Categorias para gráfico
        $sqlCat = "SELECT categoria, COUNT(*) as total FROM relatos GROUP BY categoria";
        $resultCat = $pdo->query($sqlCat)->fetchAll(PDO::FETCH_ASSOC);
        $categorias = array_column($resultCat, 'total', 'categoria');
        */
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
            <a href="{{ route('index') }}">Home</a>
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