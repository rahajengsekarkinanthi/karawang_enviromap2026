@extends('layouts.template')

@section('styles')
<style>
    body {
        background-color: #f5f7fb;
    }

    .hero {
        background: linear-gradient(135deg, #0f4c81, #1fa463);
        border-radius: 25px;
        padding: 55px;
        color: white;
        box-shadow: 0 10px 30px rgba(0,0,0,.15);
    }

    .hero h1 {
        font-size: 42px;
        font-weight: 700;
    }

    .hero p {
        font-size: 17px;
        line-height: 1.8;
        max-width: 850px;
    }

    .badge-enviro {
        background: rgba(255,255,255,.2);
        padding: 8px 18px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 15px;
    }

    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        height: 100%;
        border: none;
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
        transition: .3s;
    }

    .feature-card:hover {
        transform: translateY(-7px);
    }

    .feature-icon {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #e7f4ee;
        color: #1fa463;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        margin-bottom: 20px;
    }

    .section-title {
        font-weight: 700;
        color: #0f4c81;
    }

    .info-box {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
    }
</style>
@endsection


@section('content')

<div class="container mt-4">


    <!-- Hero -->
    <div class="hero">

        <div class="badge-enviro">
            <i class="fa-solid fa-industry"></i>
            Industrial Insight WebGIS
        </div>

        <h1>
            Karawang EnviroMap
        </h1>

        <p class="mt-3">
            Platform WebGIS yang menyajikan informasi persebaran industri
            dan kondisi lingkungan berbasis data spasial.
            Sistem ini digunakan untuk memvisualisasikan lokasi industri,
            menganalisis wilayah terdampak, serta mendukung pemahaman
            hubungan antara kawasan industri dan permukiman sekitar.
        </p>

    </div>



    <!-- Features -->
    <h3 class="section-title mt-5 mb-4">
        Fitur Utama
    </h3>


    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-industry"></i>
                </div>

                <h5 class="fw-bold">
                    Industrial Mapping
                </h5>

                <p class="text-muted">
                    Menampilkan persebaran lokasi industri
                    di wilayah Karawang secara interaktif
                    menggunakan peta digital.
                </p>

            </div>
        </div>



        <div class="col-md-4">
            <div class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-earth-americas"></i>
                </div>

                <h5 class="fw-bold">
                    Spatial Analysis
                </h5>

                <p class="text-muted">
                    Melakukan analisis spasial menggunakan
                    metode buffer untuk mengetahui jangkauan
                    pengaruh industri terhadap wilayah sekitar.
                </p>

            </div>
        </div>



        <div class="col-md-4">
            <div class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <h5 class="fw-bold">
                    Industrial Insight
                </h5>

                <p class="text-muted">
                    Menyajikan informasi statistik seperti jumlah industri,
                    luas kawasan, dan wilayah permukiman terdampak.
                </p>

            </div>
        </div>


    </div>



    <!-- About -->
    <div class="info-box mt-5 mb-4">

        <h4 class="section-title">
            Tentang Karawang EnviroMap
        </h4>

        <p class="text-muted mt-3">
            Karawang EnviroMap merupakan aplikasi WebGIS yang dikembangkan
            untuk mendukung penyajian informasi spasial terkait kawasan industri.
            Dengan memanfaatkan Laravel, PostgreSQL, dan Leaflet,
            sistem mengintegrasikan data spasial industri dan permukiman
            sehingga menghasilkan informasi berbasis lokasi yang mudah dipahami.
        </p>

    </div>


</div>

@endsection