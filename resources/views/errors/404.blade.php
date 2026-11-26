@extends('layouts.public')
@section('content')
    <div class="container text-center my-5 py-5">
        <h1 class="display-1 fw-bold text-danger">404</h1>
        <h2 class="mb-3">Página no encontrada</h2>
        <p class="lead text-muted mb-4">Lo sentimos, la página que buscas no existe.</p>
        <a href="{{ route('home') }}" class="btn btn-danger">Volver al inicio</a>
        <a href="{{ route('peticiones.index') }}" class="btn btn-outline-danger">Ver peticiones</a>
    </div>
@endsection
