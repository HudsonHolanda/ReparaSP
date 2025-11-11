{{-- resources/views/web/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Dashboard - ReparaSP</title>

    <link href="{{ url('assets/css/dashboard.css') }}" rel="stylesheet"/>
    {{-- Leaflet CSS e MarkerCluster CSS (CDN único) --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="" crossorigin=""/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

    <style>
      /* Garante altura mínima dos mapas (você pode mover para seu CSS) */
      #map, #heatmap {
        width: 100%;
        height: 420px;
        border-radius: 8px;
      }
      /* popup content */
      .popup-content h3 { margin:0 0 6px; font-size:16px; }
      .stat-value { font-size: 1.6rem; font-weight: 700; }
      /* botão das listas para foco */
      .relato-item { cursor: pointer; padding:10px; border-bottom:1px solid #f0f0f0; }
      .relato-item:hover { background:#f7f7fb; }

      .leaflet-heatmap-layer {
        mix-blend-mode: multiply; /* mistura melhor com o mapa base */
        }
    </style>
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

    <main class="container">
        <header>
            <h1>Dashboard de Infraestrutura</h1>
            <p class="subtitle">Gestão de Relatos e Manutenções com Geolocalização</p>
        </header>

        {{-- Estatísticas calculadas a partir de $relatos --}}
        @php
            // garante que $relatos seja coleção (caso controller envie array)
            $reportsCollection = collect($relatos ?? []);
            $totalPendentes = $reportsCollection->where('status','pendente')->count();
            $totalAndamento = $reportsCollection->where('status','em-andamento')->count();
            $totalConcluidos = $reportsCollection->where('status','concluido')->count();
            // urgentes: aqui eu considerarei 'urgente' se campo 'urgente' existir e for truthy
            $totalUrgentes = $reportsCollection->where('urgente', true)->count();
        @endphp

        <div class="stats-grid">
            <div class="stat-card pendente">
                <h3>Pendentes</h3>
                <div class="stat-value" id="stat-pendente">{{ $totalPendentes }}</div>
            </div>
            <div class="stat-card em-andamento">
                <h3>Em Andamento</h3>
                <div class="stat-value" id="stat-andamento">{{ $totalAndamento }}</div>
            </div>
            <div class="stat-card concluido">
                <h3>Concluídos</h3>
                <div class="stat-value" id="stat-concluido">{{ $totalConcluidos }}</div>
            </div>
            <div class="stat-card urgente">
                <h3>Urgentes</h3>
                <div class="stat-value" id="stat-urgente">{{ $totalUrgentes }}</div>
            </div>
        </div>

        <div class="maps-section">
            <div class="card">
                <h2>Mapa de Relatos</h2>
                <div class="map-container"><div id="map"></div></div>
            </div>

            <div class="card">
                <h2>Mapa de Calor</h2>
                <div class="map-container"><div id="heatmap"></div></div>
            </div>
        </div>

        <div class="main-content">
            <div class="card">
                <h2>Relatos Recentes</h2>
                <div class="filters">
                    <button class="filter-btn active" data-filter="todos">Todos</button>
                    <button class="filter-btn" data-filter="pendente">Pendentes</button>
                    <button class="filter-btn" data-filter="em-andamento">Em Andamento</button>
                    <button class="filter-btn" data-filter="concluido">Concluídos</button>
                </div>

                <div id="lista-relatos">
                    {{-- Se quiser, renderiza já do PHP (progressive enhancement), mas o JS também preencherá --}}
                    @foreach($reportsCollection->sortByDesc('created_at') as $r)
                        <div class="relato-item" data-lat="{{ $r['latitude'] ?? '' }}" data-lng="{{ $r['longitude'] ?? '' }}" data-status="{{ $r['status'] ?? '' }}" onclick="focusOnMapFromElem(this)">
                            <div><strong>#{{ $r['id'] ?? $r['titulo'] ?? '' }}</strong> — {{ \Illuminate\Support\Str::limit($r['descricao'] ?? '', 120) }}</div>
                            <small>{{ ($r['logradouro'] ?? '') . ' ' . ($r['bairro'] ?? '') . ' - ' . ($r['localidade'] ?? '') }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="card" style="margin-bottom: 25px;">
                    <h2>Prioridade Alta</h2>
                    <ul class="prioridade-lista" id="lista-prioridades">
                        @foreach($reportsCollection->where('urgente', true)->take(8) as $u)
                            <li class="prioridade-item" onclick="jumpToCoords({{ $u['latitude'] ?? 'null' }}, {{ $u['longitude'] ?? 'null' }})">
                                <div class="info">
                                    <div class="titulo">{{ \Illuminate\Support\Str::limit($u['descricao'] ?? '', 80) }}</div>
                                    <div class="local">{{ ($u['logradouro'] ?? '') . ' - ' . ($u['localidade'] ?? '') }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card">
                    <h2>Relatos por Categoria</h2>
                    <div class="chart-container" id="chart"></div>
                </div>
            </div>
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

    {{-- SCRIPTS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Recebe relatos do backend (blade converte)
        const relatosRaw = @json($reportsCollection->values());
        // Normaliza e filtra apenas records com lat/lng válidos
        const relatos = relatosRaw.map(r => ({
            id: r.id ?? null,
            descricao: r.descricao ?? r.titulo ?? '',
            status: r.status ?? '',
            logradouro: r.logradouro ?? '',
            bairro: r.bairro ?? '',
            localidade: r.localidade ?? '',
            created_at: r.created_at ?? r.createdAt ?? null,
            urgente: !!r.urgente,
            lat: r.latitude ? parseFloat(r.latitude) : null,
            lng: r.longitude ? parseFloat(r.longitude) : null
        }));

        // ---- Helpers ----
        function hasValidCoords(item){ return item.lat !== null && !isNaN(item.lat) && item.lng !== null && !isNaN(item.lng); }

        // ---------- Inicializa mapa de relatos ----------
        const map = L.map('map').setView([-23.55, -46.63], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(map);

        const markers = L.markerClusterGroup();

        const statusColors = { 'pendente':'#FF9B54', 'em-andamento':'#7180B9', 'concluido':'#333' };

        relatos.forEach(r => {
            if (!hasValidCoords(r)) return;
            const color = statusColors[r.status] || '#777';
            const icon = L.divIcon({
                className: 'custom-marker',
                html: `<div style="background:${color}; width:18px; height:18px; border-radius:50%; border:2px solid #fff;"></div>`,
                iconSize: [18,18],
                iconAnchor: [9,9]
            });
            const marker = L.marker([r.lat, r.lng], { icon });
            marker.bindPopup(`<div class="popup-content"><h3>${escapeHtml(r.descricao)}</h3><div>${escapeHtml((r.logradouro||'') + ' ' + (r.bairro||'') + ' - ' + (r.localidade||''))}</div><small>${r.created_at ? new Date(r.created_at).toLocaleDateString() : ''}</small></div>`);
            markers.addLayer(marker);
        });

        map.addLayer(markers);

        // centraliza mapa nos bounds se tiver marcadores
        if (markers.getLayers().length) {
            try {
                map.fitBounds(markers.getBounds().pad(0.2));
            } catch(e){ console.warn('fitBounds:', e); }
        }

        // ---------- Inicializa mapa de calor ----------
        const heatmapMap = L.map('heatmap').setView(map.getCenter(), map.getZoom());
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors', opacity: 0.9
        }).addTo(heatmapMap);

        // Filtra relatos com coordenadas válidas
        const heatData = relatos.filter(hasValidCoords).map(r => [
            r.lat,
            r.lng,
            r.urgente ? 1.0 : 0.6 // intensidade um pouco maior para urgentes
        ]);

        if (heatData.length) {
            const heat = L.heatLayer(heatData, {
                 radius: 20,       // tamanho dos "pontos" de calor
                 blur: 25,         // suaviza a borda (arredonda)
                 maxZoom: 13,      // mantém forma ao diminuir zoom
                 minOpacity: 0.3,  // deixa o mapa mais leve e transparente
                 gradient: {
                    0.1: 'rgba(0, 0, 255, 0.2)',    // azul claro
                    0.3: 'rgba(0, 255, 255, 0.4)',  // ciano
                    0.5: 'rgba(255, 255, 0, 0.5)',  // amarelo
                    0.7: 'rgba(255, 128, 0, 0.6)',  // laranja
                    1.0: 'rgba(255, 0, 0, 0.7)'     // vermelho vivo no centro
        }
            }).addTo(heatmapMap);

            // Ajusta visualização automática
            try {
                heatmapMap.fitBounds(L.latLngBounds(heatData.map(p => [p[0], p[1]])));
            } catch (e) {}
        } else {
            console.warn('Nenhum ponto de calor disponível');
        }

        // ---------- Renderiza listas com JS (ainda tem os itens do blade, mas isso re-renderiza/filtra) ----------
        function renderRelatos(filter='todos'){
            const container = document.getElementById('lista-relatos');
            const list = relatos.filter(r => {
                if (filter==='todos') return true;
                return (r.status === filter);
            }).sort((a,b) => (new Date(b.created_at||0) - new Date(a.created_at||0)));
            container.innerHTML = list.map(r => `
                <div class="relato-item" data-lat="${r.lat ?? ''}" data-lng="${r.lng ?? ''}" data-status="${r.status}">
                    <div><strong>#${r.id ?? ''}</strong> — ${truncate(r.descricao, 120)}</div>
                    <small>${escapeHtml(r.logradouro || '')} ${escapeHtml(r.bairro || '')} — ${escapeHtml(r.localidade || '')}</small>
                </div>
            `).join('');
            // adiciona listeners para foco
            container.querySelectorAll('.relato-item').forEach(el => el.addEventListener('click', ()=> focusOnMapFromElem(el)));
        }
        renderRelatos();

        // filtros
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function(e){
                document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
                this.classList.add('active');
                renderRelatos(this.dataset.filter);
            });
        });

        // Função ao clicar na lista: centraliza no marker (se tiver coords)
        window.focusOnMapFromElem = function(elem){
            const lat = parseFloat(elem.dataset.lat);
            const lng = parseFloat(elem.dataset.lng);
            if (!isNaN(lat) && !isNaN(lng)) {
                map.setView([lat,lng], 18);
                L.popup().setLatLng([lat,lng]).setContent(elem.querySelector('div').innerHTML).openOn(map);
            } else {
                alert('Localização deste relato não disponível.');
            }
        };

        window.jumpToCoords = function(lat, lng){
            if (!lat || !lng) return alert('Coordenadas inválidas.');
            map.setView([lat, lng], 18);
        };

        // pequenas helpers
        function truncate(s, n){ return s.length>n? s.slice(0,n-1)+'…': s; }
        function escapeHtml(unsafe){ return String(unsafe||'').replace(/[&<>"'`]/g, c=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;', '`':'&#96;' })[c]); }
    });
    </script>
</body>
</html>
