@extends('layouts.template')

@section('styles')
    <!-- <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css"> -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body {
            background-color: #f3f7f5;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
        }

        .card-header {
            background: linear-gradient(135deg, #0f4c81, #1fa463);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }

        .stat-card {
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-body {
            padding: 25px;
        }

        .stat-card h2 {
            color: #0f4c81;
            font-size: 2.2rem;
            margin-top: 10px;
        }
    </style>
@endsection

@section('content')

    <div class="container mt-4">

        {{-- Grafik / Tabel Utama --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3>Sebaran Industri per Kecamatan</h3>
            </div>
            <div class="card-body">
                <canvas id="chartIndustri" height="80"></canvas>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h3>Luas Permukiman Terdampak per Kecamatan</h3>
            </div>
            <div class="card-body">
                <canvas id="chartRisiko" height="80"></canvas>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="row">

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Jumlah Industri</h5>
                        <h2 class="fw-bold">{{ $jumlahIndustri }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Total Luas Industri</h5>
                        <h2 class="fw-bold">
                            {{ number_format($luasIndustri, 2, ',', '.') }} Ha
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Luas Permukiman</h5>
                        <h2 class="fw-bold">
                            {{ number_format($luasPermukiman, 2, ',', '.') }} Ha
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Total Luas Permukiman Terdampak</h5>
                        <h2 class="fw-bold">
                            {{ number_format($luasTerdampak, 2, ',', '.') }} Ha
                        </h2>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="container mt-4">

        <div class="row">

            {{-- CHOROPLETH --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Choropleth Kecamatan
                    </div>
                    <div class="card-body p-0">
                        <div id="mapChoro" style="height:600px;"></div>
                    </div>
                </div>
            </div>

            {{-- BUFFER --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Buffer Industri
                    </div>
                    <div class="card-body p-0">
                        <div id="mapBuffer" style="height:600px;"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('scripts')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        var mapChoro = L.map('mapChoro').setView([-6.252283, 107.3543], 10);
        var mapBuffer = L.map('mapBuffer').setView([-6.252283, 107.3543], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OSM'
        }).addTo(mapChoro);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OSM'
        }).addTo(mapBuffer);

        function getColor(d) {
            return d > 20 ? '#800026' :
                d > 15 ? '#BD0026' :
                    d > 10 ? '#E31A1C' :
                        d > 5 ? '#FC4E2A' :
                            d > 0 ? '#FD8D3C' :
                                '#FFEDA0';
        }

        function style(feature) {
            return {
                fillColor: getColor(feature.properties.jml_industri),
                weight: 1,
                color: '#333',
                fillOpacity: 0.7
            };
        }

        var choroLayer = L.geoJSON(null, {
            style: style,
            onEachFeature: function (feature, layer) {
                layer.bindPopup(
                    "Kecamatan " + feature.properties.namobj +
                    "<br>Industri: " + feature.properties.jml_industri
                );
            }
        });

        $.getJSON("{{ route('geojson_kecamatan') }}", function (data) {
            choroLayer.addData(data);
            mapChoro.addLayer(choroLayer);
        });

        $.getJSON("{{ route('geojson_kecamatan') }}", function (data) {

            let kecamatan = [];
            let luas500 = [];
            let luas1000 = [];
            let luas3000 = [];

            data.features.forEach(function (feature) {

                let l500 = parseFloat(feature.properties.luas_500) || 0;
                let l1000 = parseFloat(feature.properties.luas_1000) || 0;
                let l3000 = parseFloat(feature.properties.luas_3000) || 0;

                // total luas terdampak
                let total = l500 + l1000 + l3000;

                // skip jika tidak terdampak
                if (total <= 0) {
                    return;
                }

                kecamatan.push(feature.properties.namobj);

                luas500.push(l500);
                luas1000.push(l1000);
                luas3000.push(l3000);

            });

            new Chart(document.getElementById('chartRisiko'), {

                type: 'bar',

                data: {
                    labels: kecamatan,

                    datasets: [
                        {
                            label: 'Risiko Tinggi (500 m)',
                            data: luas500,
                            backgroundColor: '#dc3545'
                        },
                        {
                            label: 'Risiko Sedang (1000 m)',
                            data: luas1000,
                            backgroundColor: '#ffc107'
                        },
                        {
                            label: 'Risiko Rendah (3000 m)',
                            data: luas3000,
                            backgroundColor: '#198754'
                        }
                    ]
                },

                options: {

                    indexAxis: 'y',

                    responsive: true,

                    plugins: {
                        // title: {
                        //     display: true,
                        //     text: 'Luas Permukiman Terdampak per Kecamatan'
                        // }
                    },

                    scales: {

                        x: {
                            stacked: true,
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Luas (Ha)'
                            }
                        },

                        y: {
                            stacked: true
                        }

                    }

                }

            });

        });

        $.getJSON("{{ route('geojson_kecamatan') }}", function (data) {

            choroLayer.addData(data);
            mapChoro.addLayer(choroLayer);

            // DATA GRAFIK
            let labels = [];
            let values = [];

            data.features.forEach(function (feature) {
                labels.push(feature.properties.namobj);
                values.push(feature.properties.jml_industri);
            });

            new Chart(document.getElementById('chartIndustri'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Industri',
                        data: values
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        // title: {
                        //     display: true,
                        //     text: 'Jumlah Industri per Kecamatan'
                        // }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

        });

        //layer industri
        var industri = L.geoJSON(null, {
            onEachFeature: function (feature, layer) {
                // layer.bindPopup(
                //     "Nama: " + feature.properties.nama_industri
                // );
            }
        });

        $.getJSON("{{ route('geojson_industri') }}", function (data) {
            industri.addData(data);
            mapBuffer.addLayer(industri);
        });

        // =======================
        // BUFFER 500 M
        // =======================
        var buffer500 = L.geoJSON(null, {
            style: {
                color: "#ff0000",
                weight: 2,
                fillOpacity: 0.3
            },
            onEachFeature: function (feature, layer) {
                layer.bindPopup("Buffer Industri 500 m");
            }
        });

        $.getJSON("{{ route('geojson_buffer_500m') }}", function (data) {
            buffer500.addData(data);
            mapBuffer.addLayer(buffer500); // default tampil
        });

        // =======================
        // BUFFER 1000 M
        // =======================
        var buffer1000 = L.geoJSON(null, {
            style: {
                color: "#fffb00ff",
                weight: 2,
                fillOpacity: 0.25
            },
            onEachFeature: function (feature, layer) {
                layer.bindPopup("Buffer Industri 1000 m");
            }
        });

        $.getJSON("{{ route('geojson_buffer_1000m') }}", function (data) {
            buffer1000.addData(data);
        });

        // =======================
        // BUFFER 3000 M
        // =======================
        var buffer3000 = L.geoJSON(null, {
            style: {
                color: "#00ff66ff",
                weight: 2,
                fillOpacity: 0.2
            },
            onEachFeature: function (feature, layer) {
                layer.bindPopup("Buffer Industri 3000 m");
            }
        });

        $.getJSON("{{ route('geojson_buffer_3000m') }}", function (data) {
            buffer3000.addData(data);
        });

        // =======================
        // LAYER CONTROL
        // =======================
        var overlayMaps = {
            "Buffer 500 m": buffer500,
            "Buffer 1000 m": buffer1000,
            "Buffer 3000 m": buffer3000
        };

        L.control.layers(null, overlayMaps, {
            collapsed: false
        }).addTo(mapBuffer);

    </script>

@endsection