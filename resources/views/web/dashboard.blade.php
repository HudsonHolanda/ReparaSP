{{-- resources/views/web/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Dashboard - ReparaSP</title>

    <link href="https://reparasp.up.railway.app/assets/css/dashboard.css" rel="stylesheet"/>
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
                    <a href="{{ route('dashboard') }}" class="btn white active">Dashboard</a>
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
            // urgente se apoios >= 10
            $totalUrgentes = $reportsCollection->where('apoios', '>=', 10)->count();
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
                    <button class="filter-btn" data-filter="urgente">Urgentes</button>
                </div>

                <div id="lista-relatos">
                    {{-- Itens iniciais (serão re-renderizados por JS) --}}
                    @foreach($reportsCollection->sortByDesc('created_at') as $r)
                        <div class="relato-item" data-lat="{{ $r['latitude'] ?? '' }}" data-lng="{{ $r['longitude'] ?? '' }}" data-status="{{ $r['status'] ?? '' }}" onclick="focusOnMapFromElem(this)">
                            <div>
                                <strong>#{{ $r['id'] ?? '' }}</strong> — {{ \Illuminate\Support\Str::limit($r['descricao'] ?? '', 120) }}
                                @if($r['urgente']) <span class="urgencia-badge" style="background:#d62828;color:#fff;padding:2px 5px;border-radius:4px;font-size:0.7rem;">URGENTE</span> @endif
                            </div>
                            <small>{{ ($r['logradouro'] ?? '') . ' ' . ($r['bairro'] ?? '') . ' - ' . ($r['localidade'] ?? '') }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="card" style="margin-bottom: 25px;">
                    <h2>Prioridade Alta (Urgentes)</h2>
                    <ul class="prioridade-lista" id="lista-prioridades">
                        @foreach($reportsCollection->where('apoios', '>=', 10)->take(8) as $u)
                            <li class="prioridade-item" onclick="jumpToCoords({{ $u['latitude'] ?? 'null' }}, {{ $u['longitude'] ?? 'null' }})">
                                <div class="info">
                                    <div class="titulo">{{ \Illuminate\Support\Str::limit($u['descricao'] ?? '', 80) }}</div>
                                    <div class="local">{{ ($u['logradouro'] ?? '') . ' - ' . ($u['localidade'] ?? '') }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- <div class="card">
                    <h2>Relatos por Categoria</h2>
                    <div class="chart-container" id="chart"></div>
                </div> -->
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
        const relatosRaw = @json($reportsCollection->values());

        const relatos = relatosRaw.map(r => {
            const apoios = parseInt(r.apoios ?? 0);
            const isUrgente = apoios >= 10 || r.urgente === true || r.urgente === 1;

            return {
                id: r.id ?? null,
                descricao: r.descricao ?? r.titulo ?? '',
                status: r.status ?? '',
                logradouro: r.logradouro ?? '',
                bairro: r.bairro ?? '',
                localidade: r.localidade ?? '',
                created_at: r.created_at ?? r.createdAt ?? null,
                apoios,
                urgente: isUrgente,
                lat: r.latitude ? parseFloat(r.latitude) : null,
                lng: r.longitude ? parseFloat(r.longitude) : null
            };
        });

        function hasValidCoords(item){
            return item.lat !== null && !isNaN(item.lat) && item.lng !== null && !isNaN(item.lng);
        }

        // ---------- Mapa ----------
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
            marker.bindPopup(`
                <div class="popup-content">
                    <h3>${escapeHtml(r.descricao)}</h3>
                    <div>${escapeHtml((r.logradouro||'') + ' ' + (r.bairro||'') + ' - ' + (r.localidade||''))}</div>
                    <small>${r.created_at ? new Date(r.created_at).toLocaleDateString() : ''}</small>
                </div>
            `);
            markers.addLayer(marker);
        });
        map.addLayer(markers);
        if (markers.getLayers().length) {
            try { map.fitBounds(markers.getBounds().pad(0.2)); } catch(e){}
        }

        // ---------- Heatmap ----------
        const heatmapMap = L.map('heatmap').setView(map.getCenter(), map.getZoom());
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors', opacity: 0.9
        }).addTo(heatmapMap);
        const heatData = relatos.filter(hasValidCoords).map(r => [
            r.lat,
            r.lng,
            r.urgente ? 1.0 : 0.6
        ]);
        if (heatData.length) {
            const heat = L.heatLayer(heatData, {
                radius: 20, blur: 25, maxZoom: 13, minOpacity: 0.3,
                gradient: {
                    0.1: 'rgba(0, 0, 255, 0.2)',
                    0.3: 'rgba(0, 255, 255, 0.4)',
                    0.5: 'rgba(255, 255, 0, 0.5)',
                    0.7: 'rgba(255, 128, 0, 0.6)',
                    1.0: 'rgba(255, 0, 0, 0.7)'
                }
            }).addTo(heatmapMap);
            try { heatmapMap.fitBounds(L.latLngBounds(heatData.map(p => [p[0], p[1]]))); } catch(e){}
        }

        // ---------- Render Relatos ----------
        function renderRelatos(filtro='todos'){
            const container = document.getElementById('lista-relatos');
            const list = relatos.filter(r => {
                if (filtro === 'todos') return true;
                if (filtro === 'urgente') return !!r.urgente;
                return r.status === filtro;
            }).sort((a,b) => new Date(b.created_at) - new Date(a.created_at));

            container.innerHTML = list.map(r => `
                <div class="relato-item" data-lat="${r.lat}" data-lng="${r.lng}">
                    <div class="relato-info">
                        <div><strong>#${r.id}</strong> — ${escapeHtml(r.descricao?.slice(0,120) ?? '')}
                            ${r.urgente ? '<span style="background:#d62828;color:#fff;padding:2px 6px;border-radius:4px;font-size:0.7rem;margin-left:8px;">URGENTE</span>' : ''}
                        </div>
                        <small>${escapeHtml(r.logradouro ?? '')} - ${escapeHtml(r.localidade ?? '')}</small>
                    </div>
                    <div class="relato-actions">
                        <a href="/relatos/${r.id}/" class="btn-icon" title="Ver detalhes">👁️</a>
                        <button class="btn-icon menu-btn" title="Mais opções" data-id="${r.id}">⋮</button>
                        <div class="dropdown-menu-status" id="menu-${r.id}">
                            <button class="status-option" data-status="pendente">Pendente</button>
                            <button class="status-option" data-status="em-andamento">Em Andamento</button>
                            <button class="status-option" data-status="concluido">Concluído</button>
                        </div>
                    </div>
                </div>
            `).join('');

            // Eventos dos botões de menu (⋮)
            document.querySelectorAll('.menu-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const menu = document.getElementById(`menu-${btn.dataset.id}`);
                    document.querySelectorAll('.dropdown-menu-status').forEach(m => m.classList.remove('active'));
                    menu.classList.toggle('active');
                });
            });

            // Fecha menus ao clicar fora
            document.addEventListener('click', () => {
                document.querySelectorAll('.dropdown-menu-status').forEach(m => m.classList.remove('active'));
            });

            // Ações de alterar status
            document.querySelectorAll('.status-option').forEach(opt => {
                opt.addEventListener('click', async () => {
                    const relatoId = opt.closest('.dropdown-menu-status').id.replace('menu-', '');
                    const novoStatus = opt.dataset.status;

                    try {
                        const res = await fetch(`/dashboard/relatos/${relatoId}/status`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ status: novoStatus })
                        });
                        const data = await res.json();
                        if (data.success) {
                            alert(`Status do relato #${relatoId} alterado para ${novoStatus}.`);
                            location.reload();
                        } else {
                            alert('Erro ao alterar status.');
                        }
                    } catch (err) {
                        console.error(err);
                        alert('Erro de conexão.');
                    }
                });
            });
        }

        renderRelatos();
        document.getElementById('stat-urgente').textContent = relatos.filter(r => !!r.urgente).length;

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function(){
                document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
                this.classList.add('active');
                renderRelatos(this.dataset.filter);
            });
        });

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

        function escapeHtml(unsafe){
            return String(unsafe||'').replace(/[&<>"'`]/g,
                c=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;', '`':'&#96;' })[c]);
        }
    });

    // ---------- MENU ----------
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('nav-menu');
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
    });
    document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const dropdown = toggle.parentElement;
            document.querySelectorAll('.dropdown').forEach(d => {
                if (d !== dropdown) d.classList.remove('active');
            });
            dropdown.classList.toggle('active');
        });
    });
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
    });
    </script>
</body>
</html>
