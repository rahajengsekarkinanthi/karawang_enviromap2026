@extends('layouts.template')

@section('styles')
    <!-- <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css"> -->

    <style>
        body {
            background-color: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
        }

        .card-header {
            background: linear-gradient(135deg, #89a2eb, #224abe);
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
            color: #224abe;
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
                Grafik atau tabel di sini
            </div>
        </div>

        {{-- Statistik --}}
        <div class="row">

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Jumlah Industri</h5>
                        <h2 class="fw-bold">125</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Total Luas Industri</h5>
                        <h2 class="fw-bold">1.245 Ha</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Luas Permukiman</h5>
                        <h2 class="fw-bold">348</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Kecamatan</h5>
                        <h2 class="fw-bold">30</h2>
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

    <script>
        var mapChoro = L.map('mapChoro').setView([-6.9, 112.5], 11);
        var mapBuffer = L.map('mapBuffer').setView([-6.9, 112.5], 11);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OSM'
        }).addTo(mapChoro);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OSM'
        }).addTo(mapBuffer);

        function getColor(d) {
            return d > 50 ? '#800026' :
                d > 30 ? '#BD0026' :
                    d > 20 ? '#E31A1C' :
                        d > 10 ? '#FC4E2A' :
                            d > 5 ? '#FD8D3C' :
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
                    feature.properties.nama +
                    "<br>Industri: " + feature.properties.jml_industri
                );
            }
        });

        $.getJSON("{{ route('geojson_kecamatan') }}", function (data) {
            choroLayer.addData(data);
            mapChoro.addLayer(choroLayer);
        });

        var bufferLayer = L.geoJSON(null, {
            style: {
                color: "red",
                weight: 2,
                fillOpacity: 0.2
            }
        });

        $.getJSON("{{ route('geojson_buffer_industri') }}", function (data) {
            bufferLayer.addData(data);
            mapBuffer.addLayer(bufferLayer);
        });
    </script>

@endsection