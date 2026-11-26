<!DOCTYPE html>
<html lang="es">
<head>
    <title>Change.org</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('estilos.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-sm bg-light navbar-light">
    <div class="container-fluid">
        <a class="navbar-brand text-danger fs-2" href="{{ route('home') }}">Change.org</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link fs-4 m-2" href="{{ route('peticiones.index') }}">Peticiones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fs-4 m-2" href="{{ route('peticiones.create') }}">Inicia una petición</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link fs-4 m-2" href="{{ route('peticiones.mine') }}">Mis peticiones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-4 m-2" href="{{ route('peticiones.peticionesfirmadas') }}">Peticiones firmadas</a>
                    </li>
                @endauth
            </ul>
            @guest
                <a class="nav-link fs-5 m-2 link-danger" href="{{ route('register') }}">Register</a>
                <a class="nav-link fs-5 m-2 link-danger" href="{{ route('login') }}">Login</a>
            @else
                {{-- Usuario logueado: nombre e imagen a la derecha con desplegable --}}
                <div class="dropdown m-2">
                    <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" href="#"
                       id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('vendor/assets/images/faces/face1.jpg') }}" alt="{{ Auth::user()->name }}"
                             width="40" height="40" class="rounded-circle me-2" style="object-fit: cover">
                        <span class="fs-5">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Mi perfil</a></li>
                        <li><a class="dropdown-item" href="{{ route('peticiones.mine') }}">Mis peticiones</a></li>
                        <li><a class="dropdown-item" href="{{ route('peticiones.peticionesfirmadas') }}">Peticiones firmadas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endguest
        </div>
    </div>
</nav>

{{-- Errores técnicos (flash): se guardan en sesión y se muestran una sola vez --}}
@if (session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@yield('content')

<footer class="bg-light text-muted mt-5 pt-4 border-top">
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-3">
                <h5 class="text-danger">Change.org</h5>
                <p class="small">La mayor plataforma de peticiones del mundo.</p>
            </div>
            <div class="col-md-3 mb-3">
                <h6 class="text-uppercase fw-bold">Acerca de</h6>
                <ul class="list-unstyled small">
                    <li><a href="#" class="text-muted text-decoration-none">Sobre nosotros</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Impacto</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Empleo</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h6 class="text-uppercase fw-bold">Comunidad</h6>
                <ul class="list-unstyled small">
                    <li><a href="#" class="text-muted text-decoration-none">Blog</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Prensa</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h6 class="text-uppercase fw-bold">Ayuda</h6>
                <ul class="list-unstyled small">
                    <li><a href="#" class="text-muted text-decoration-none">Ayuda</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Privacidad</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Términos</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center py-3 border-top small">
            &copy; {{ date('Y') }} Change.org
        </div>
    </div>
</footer>

</body>
</html>
