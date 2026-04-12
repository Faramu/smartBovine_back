<!DOCTYPE html>
<html>

<head>
    <title>Google Maps GPS Sapi</title>
    <style>
        #map {
            height: 500px;
            width: 100%;
            margin-top: 20px;
            border-radius: 12px;
        }

        .form-container {
            background: #f4f4f4;
            padding: 20px;
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <h1>🛰️ Monitor Sapi (Google Maps Edition)</h1>

    <div class="form-container">
        <form action="{{ route('google_gps.store') }}" method="POST" id="gpsForm">
            @csrf
            <input type="text" name="device_name" id="device_name" placeholder="Nama Sapi" required>
            <input type="text" name="latitude" id="lat_input" placeholder="Latitude" required>
            <input type="text" name="longitude" id="lng_input" placeholder="Longitude" required>
            <button type="submit">💾 Simpan</button>
        </form>
    </div>

    <div id="map"></div>

    <script>
        let map;
        let selectedDevice = "";
        const jalurSapi = @json($paths);

        function initMap() {
            // Pusat peta
            map = new google.maps.Map(document.getElementById("map"), {
                center: {
                    lat: -7.0,
                    lng: 110.0
                },
                zoom: 5,
            });

            // Klik peta untuk ambil koordinat
            map.addListener("click", (e) => {
                if (selectedDevice !== "") {
                    document.getElementById('lat_input').value = e.latLng.lat().toFixed(8);
                    document.getElementById('lng_input').value = e.latLng.lng().toFixed(8);

                    new google.maps.Marker({
                        position: e.latLng,
                        map: map,
                        icon: 'http://maps.google.com/mapfiles/ms/icons/yellow-dot.png'
                    });
                }
            });

            // Render Jalur & Marker
            Object.keys(jalurSapi).forEach(name => {
                const pathCoords = jalurSapi[name];

                // Gambar Polyline
                new google.maps.Polyline({
                    path: pathCoords,
                    geodesic: true,
                    strokeColor: "#FF0000",
                    strokeOpacity: 1.0,
                    strokeWeight: 2,
                    map: map
                });

                // Marker Tambah Node (Mirip fitur OSM tadi)
                pathCoords.forEach((coord) => {
                    const marker = new google.maps.Marker({
                        position: coord,
                        map: map,
                        title: name
                    });

                    const infoWindow = new google.maps.InfoWindow({
                        content: `<b>${name}</b><br><button onclick="setDevice('${name}')">➕ Tambah Node</button>`
                    });

                    marker.addListener("click", () => {
                        infoWindow.open(map, marker);
                    });
                });
            });
        }

        function setDevice(name) {
            selectedDevice = name;
            document.getElementById('device_name').value = name;
            alert("Klik di peta untuk tambah node " + name);
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
</body>

</html>
