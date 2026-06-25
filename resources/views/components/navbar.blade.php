@props([
    'icon' => 'fa-regular fa-house',
    'title' => 'WebGIS'
])

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="{{ $icon }}"></i> {{ $title }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="position-absolute top-50 start-50 translate-middle fw-bold fs-5">
           🏭 Karawang EnviroMap: Industrial Insight 🗺️
        </div>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{route('home')}}"> <i
                            class="fa-regular fa-house"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('peta')}}"> <i class="fa-regular fa-map"></i> Map</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('insight')}}"> <i class="fa-solid fa-chart-line"></i> Insight</a>
                </li>

                <!-- <li class="nav-item bg-primary rounded">
                    <a class="nav-link text-white" href="{{route('login')}}"> 
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Login</a>
                </li> -->
                <!-- @auth
                <li class="nav-item bg-danger rounded">
                    <form action="{{route('logout')}}" method="POST"> 
                        @csrf
                        <button type="submit" class="nav-link text-white">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                        </button>
                        </form>
                </li>
                @endauth -->
            </ul>
        </div>
    </div>
</nav>