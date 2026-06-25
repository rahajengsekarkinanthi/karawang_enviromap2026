@extends('layouts.template')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

    <style>
        body,
        html {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        html,

        #map {
            height: calc(100vh - 56px);
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <div id="map"></div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script src="https://unpkg.com/@terraformer/wkt"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        var map = L.map('map').setView([-6.252283, 107.3543], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var permukiman = L.geoJSON(null, {
            style: function (feature) {
                return {
                    color: "#ff7700c5",
                    weight: 2,
                    fillOpacity: 0.3
                };
            },
            onEachFeature: function (feature, layer) {

                // var popup =
                //     "<b>Permukiman</b><br>" +
                //     "Nama: " + feature.properties.nama + "<br>" +
                //     "Keterangan: " + feature.properties.keterangan;

                // layer.bindPopup(popup);
            }
        });

        $.getJSON("{{ route('geojson_permukiman') }}", function (data) {
            permukiman.addData(data);
            map.addLayer(permukiman);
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
            map.addLayer(industri);
        });

        //layer kecamatan
        var kecamatan = L.geoJSON(null, {

            style: function (feature) {
                return {
                    color: "#727272ff",        // outline merah
                    weight: 2,           // ketebalan garis
                    fillOpacity: 0       // tidak ada warna isi
                };
            },

            onEachFeature: function (feature, layer) {
                layer.bindPopup(
                    "Kecamatan " + feature.properties.namobj
                );
            }
        });

        $.getJSON("{{ route('geojson_kecamatan') }}", function (data) {
            kecamatan.addData(data);
            map.addLayer(kecamatan);
        });

        // Control Layer
        var baseMaps = {

        };

        var overlayMaps = {
            "Sebaran Industri": industri,
            "Sebaran Permukiman": permukiman,
        };

        var controllayer = L.control.layers(baseMaps, overlayMaps);
        controllayer.addTo(map);

    </script>
    
@endsection