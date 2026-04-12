<!DOCTYPE html>
<html>

<head>
    <title>GPS Sapi + Geofencing</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />

    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            background: #fdfdfd;
        }

        .click-through {
            pointer-events: none !important;
        }

        #map {
            height: 500px;
            width: 100%;
            margin-top: 20px;
            border-radius: 12px;
            border: 2px solid #ddd;
        }

        .form-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #eee;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .active-mode {
            color: #d9534f;
            font-weight: bold;
            animation: blink 1s infinite;
        }

        #notification-area {
            max-height: 200px;
            overflow-y: auto;
            margin-bottom: 15px;
        }

        @keyframes blink {
            50% {
                opacity: 0;
            }
        }
    </style>
</head>

<body>
    <h1>🛰️ Monitor GPS Sapi + Geofencing</h1>

    <div id="notification-area">
        @if (isset($allStatus) && count($allStatus) > 0)
            @foreach ($allStatus as $status)
                <div class="alert {{ $status['is_safe'] ? 'alert-success' : 'alert-danger' }}"
                    style="margin-bottom: 5px; padding: 10px;">
                    {{ $status['msg'] }}
                </div>
            @endforeach
        @endif

        {{-- Tetap simpan ini untuk feedback saat baru simpan data --}}
        @if (session('status_geofence'))
            <div class="alert alert-info" style="margin-bottom: 5px; padding: 10px;">
                ℹ️ {{ session('status_geofence') }}
            </div>
        @endif
    </div>

    <div class="form-container">
        <button type="button" onclick="detectMyLocation()"
            style="background:#007bff; color:white; border:none; padding:10px; border-radius:5px; cursor:pointer;">📍
            Lokasi Saya</button>
        <span id="status_gps"></span>
        <div id="mode_indicator"></div>

        <form action="{{ route('gps.store') }}" method="POST" id="gpsForm" style="margin-top:15px;">
            @csrf
            <input type="text" name="device_name" id="device_name" placeholder="Nama Sapi" required
                style="padding:8px;">
            <input type="text" name="latitude" id="lat_input" placeholder="Lat" required step="any"
                style="padding:8px;">
            <input type="text" name="longitude" id="lng_input" placeholder="Lng" required step="any"
                style="padding:8px;">
            <button type="submit"
                style="background:#28a745; color:white; border:none; padding:10px; border-radius:5px; cursor:pointer;">💾
                Simpan Lokasi</button>
        </form>
        <p><small>*Gunakan toolbar di kiri peta untuk menggambar <b>Pagar Virtual (Polygon)</b></small></p>
    </div>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

    <script>
        // Inisialisasi Map
        var map = L.map('map').setView([-6.5674, 107.7584], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        var jalurSapi = @json($paths);
        var semuaPagar = @json($semuaPagar); // Data dari Controller
        var selectedDevice = "";

        // 1. Render SEMUA Pagar dari Database
        semuaPagar.forEach(pagar => {
            var poly = L.polygon(JSON.parse(pagar.coordinates), {
                color: 'green',
                fillOpacity: 0.2,
                interactive: true // Supaya bisa diklik popup-nya
            }).addTo(map);

            poly.bindPopup(`
            <b>📍 ${pagar.nama_area}</b><br>
            <small>ID: ${pagar.id}</small><br><br>
            <button onclick="hapusPagar(${pagar.id})" style="background:#dc3545; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;">🗑️ Hapus Pagar</button>
        `);
        });

        // 2. Render Jalur Sapi
        Object.keys(jalurSapi).forEach(name => {
            var path = jalurSapi[name];
            L.polyline(path, {
                color: 'blue',
                weight: 3
            }).addTo(map);
            path.forEach((coord, i) => {
                var isLast = (i === path.length - 1);
                L.circleMarker(coord, {
                    radius: isLast ? 7 : 4,
                    color: isLast ? 'red' : 'blue'
                }).addTo(map).bindPopup(
                    `<b>${name}</b><br>Node ${i+1}<br>
                <button onclick="activateAddNode('${name}')">➕ Tambah Node</button>`
                );
            });
        });

        // 3. Tambahkan Toolbar Gambar (Penting!)
        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);
        var drawControl = new L.Control.Draw({
            draw: {
                polygon: true, // Hanya izinkan polygon
                polyline: false,
                rectangle: false,
                circle: false,
                marker: false,
                circlemarker: false
            },
            edit: false // Kita gunakan fitur hapus saja agar lebih simpel
        });
        map.addControl(drawControl);

        // 4. Simpan Pagar Baru
        map.on(L.Draw.Event.CREATED, function(event) {
            var layer = event.layer;
            var coords = layer.getLatLngs()[0].map(p => [p.lat, p.lng]);
            var nama = prompt("Masukkan Nama Area (Contoh: Kandang Subang):");

            if (nama) {
                fetch("{{ route('gps.pagar') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        nama_area: nama,
                        coords: coords
                    })
                }).then(() => {
                    alert("Pagar " + nama + " berhasil disimpan!");
                    location.reload();
                });
            }
        });

        // 5. Fungsi Hapus
        function hapusPagar(id) {
            if (confirm("Apakah Anda yakin ingin menghapus area geofencing ini?")) {
                fetch(`/gps/pagar/hapus/${id}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                }).then(response => {
                    if (response.ok) location.reload();
                });
            }
        }

        // Fungsi bantu lainnya
        function activateAddNode(name) {
            selectedDevice = name;
            document.getElementById('device_name').value = name;
            document.getElementById('mode_indicator').innerHTML =
                `<p class="active-mode">KLIK PETA untuk tambah lokasi ${name}</p>`;

            // TAMBAHKAN INI: Matikan interaksi semua polygon pagar agar klik bisa tembus ke map
            var polygons = document.querySelectorAll('.leaflet-interactive');
            polygons.forEach(p => {
                // Kita hanya targetkan yang berwarna hijau (pagar)
                if (p.getAttribute('fill') === 'green' || p.getAttribute('stroke') === 'green') {
                    p.classList.add('click-through');
                }
            });

            map.closePopup();
        }

        map.on('click', function(e) {
            if (selectedDevice !== "") {
                document.getElementById('lat_input').value = e.latlng.lat.toFixed(8);
                document.getElementById('lng_input').value = e.latlng.lng.toFixed(8);
                L.circleMarker(e.latlng, {
                    radius: 5,
                    color: 'orange'
                }).addTo(map);
            }
        });

        function detectMyLocation() {
            navigator.geolocation.getCurrentPosition(p => {
                document.getElementById('lat_input').value = p.coords.latitude;
                document.getElementById('lng_input').value = p.coords.longitude;
                map.setView([p.coords.latitude, p.coords.longitude], 16);
            });
        }
    </script>
</body>

</html>
