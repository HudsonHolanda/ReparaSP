<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Relato</title>
    <link href="https://reparasp.up.railway.app/assets/css/relatar.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://reparasp.up.railway.app/assets/leaflet/leaflet.css"/>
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
                <a href="{{ route('dashboard') }}" class="btn white">Dashboard</a>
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
                <img src="{{ url('assets/img/user-icon.png') }}" class="profile-icon" alt="Perfil">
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
                <form method="POST" action="{{ route('agent.logout') }}">
                    @csrf
                    <button type="submit" class="btn red">Sair</button>
                </form>
            </div>
        @endauth
    </div>
</header>
  <!-- Conteúdo Principal -->
  <main class="main-content">
      <div class="container">
          <h1>Editar Relato</h1>

          <form action="{{ route('reports.update', $report->id) }}" method="POST" enctype="multipart/form-data" class="relato-form">
              @csrf
              @method('PUT')

              <!-- Título -->
              <div class="form-group">
                  <label>
                      Título do Relato:
                      <input type="text" name="titulo" value="{{ $report->titulo }}" maxlength="64" required
                             style="padding:8px; border:2px solid #ccc; border-radius:6px; font-size:14px; width:18rem;">
                  </label>
              </div>

              <!-- Descrição -->
              <div class="form-group">
                  <label for="descricao">Descrição:</label>
                  <textarea name="descricao" id="descricao" rows="4" required>{{ $report->descricao }}</textarea>
              </div>

              <!-- Mapa -->
              <div class="map-container">
                  <label>Localização:</label>
                  <div id="map"></div>
                  <button type="button" id="locate-btn" class="btn-locate">📍 Usar minha localização</button>
              </div>

              <!-- Endereço detectado -->
              <div class="form-group address-info">
                  <label>Logradouro:
                      <input type="text" id="endereco" name="logradouro" readonly>
                  </label>

                  <label>Bairro:
                      <input type="text" id="bairro" name="bairro" readonly>
                  </label>

                  <label>Localidade:
                      <input type="text" id="cidade" name="localidade" readonly>
                  </label>

                  <label>CEP:
                      <input type="text" id="cep" name="cep" readonly>
                  </label>
              </div>

              <input type="hidden" id="latitude" name="latitude">
              <input type="hidden" id="longitude" name="longitude">

              <!-- Referência -->
              <div class="form-group">
                  <label>Referência (Opcional):
                      <input type="text" name="referencia" id="referencia" placeholder="Ex: Próximo ao mercado..." 
                      style="padding: 8px; border: 2px solid #ccc; border-radius: 6px; ont-size: 14px; background: #f7f7f7; color: #333;">
                  </label>
              </div>

              <!-- Upload da imagem -->
              <div class="form-group">
                  <label for="foto">Atualizar Foto:</label>
                  <input type="file" name="imagem" id="foto" accept="image/*">
                  <p style="font-size: 0.9rem; color:#555;">Deixe em branco caso não queira alterar a imagem.</p>
              </div>

              <button type="submit" class="btn-submit">Atualizar Relato</button>
          </form>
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


          //Sessão de configuração do OpenStreetMap, Leaflet e Nomination(OSM)
        document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('map').setView([-23.55, -46.63], 7);

        // Tile Layer OSM
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker;

        // Função de localização
        document.getElementById('locate-btn').addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Seu navegador não suporta geolocalização.');
                return;
            }

            navigator.geolocation.getCurrentPosition(success, error);
        });

        function success(position) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;

            map.setView([lat, lon], 17);

            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lon]).addTo(map);

            // Faz o reverse geocoding (busca endereço)
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    const addr = data.address;
                    document.getElementById('endereco').value = addr.road || '';
                    document.getElementById('bairro').value = addr.suburb || addr.neighbourhood || '';
                    document.getElementById('cidade').value = addr.city || addr.town || addr.village || '';
                    document.getElementById('cep').value = addr.postcode || '';
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lon;

                    // Adiciona popup
                    marker.bindPopup(`<b>${addr.road || 'Endereço desconhecido'}</b><br>${addr.city || ''}`).openPopup();
                })
                .catch(() => alert('Não foi possível obter o endereço.'));
        }

        function error() {
            alert('Não foi possível obter sua localização.');
        }

        // Clique manual no mapa
        map.on('click', function (e) {
            const { lat, lng } = e.latlng;
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);
            map.setView([lat, lng], 17);

            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    const addr = data.address;
                    document.getElementById('endereco').value = addr.road || '';
                    document.getElementById('bairro').value = addr.suburb || addr.neighbourhood || '';
                    document.getElementById('cidade').value = addr.city || addr.town || addr.village || '';
                    document.getElementById('cep').value = addr.postcode || '';
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;

                    marker.bindPopup(`<b>${addr.road || 'Endereço desconhecido'}</b><br>${addr.city || ''}`).openPopup();
                });
        });
    });
        </script>

        <script src="https://reparasp.up.railway.app/assets/leaflet/leaflet.js"></script>
  </main>

  

  <!-- FOOTER -->
  <footer class="footer">
      <div class="footer-left">
          <img src="{{ url('assets/img/logo.png') }}" alt="Mapa de SP">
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
          Copyright © Etec Carapicuíba
      </div>
  </footer>

</body>
</html>
