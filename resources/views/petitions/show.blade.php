@extends('layouts.public')
@section('content')
    <div class="container mt-4">
        <a href="{{ route('peticiones.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Volver a peticiones</a>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <h1 class="mb-3">{{ $peticion->titulo }}</h1>

                @if ($peticion->files()->first())
                    <img class="img-fluid rounded mb-3 w-100" src="{{ asset('peticiones/'.$peticion->files()->first()->name) }}"
                         alt="{{ $peticion->titulo }}">
                @endif

                <p class="text-muted mb-1">
                    Iniciada por <strong>{{ $peticion->user?->name ?? 'Usuario desconocido' }}</strong>
                    @if ($peticion->created_at)
                        el {{ $peticion->created_at->format('d/m/Y') }}
                    @endif
                </p>
                <p class="mb-4">
                    <span class="badge bg-secondary">{{ $peticion->categoria?->nombre ?? 'Sin categoría' }}</span>
                    @if ($peticion->estado === 'aceptada')
                        <span class="badge bg-success">Aceptada</span>
                    @else
                        <span class="badge bg-warning text-dark">Pendiente</span>
                    @endif
                </p>

                <h5>Dirigida a</h5>
                <p>{{ $peticion->destinatario }}</p>

                <h5>Descripción</h5>
                <p style="white-space: pre-line">{{ $peticion->descripcion }}</p>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-danger mb-0">{{ $peticion->firmantes }}</h3>
                        <p class="mb-2">personas han firmado</p>
                        @php $porcentaje = min(100, $peticion->firmantes / 300000 * 100); @endphp
                        <div class="progress mb-2" style="height: 10px;">
                            <div class="progress-bar bg-danger" style="width: {{ $porcentaje }}%"></div>
                        </div>
                        <p class="small text-muted">Objetivo: 300.000 firmas</p>

                        {{-- Firmar la petición: /peticiones/firmar/{id} --}}
                        @auth
                            @if ($peticion->firmas->contains(Auth::user()->id))
                                <button class="btn btn-secondary w-100 mb-3" disabled>Ya has firmado esta petición</button>
                            @else
                                <a href="{{ route('peticiones.firmar', $peticion->id) }}" class="btn btn-danger w-100 mb-3">Firmar esta petición</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-danger w-100 mb-1">Firmar esta petición</a>
                            <p class="small text-muted text-center">Tienes que hacer login para firmar.</p>
                        @endauth

                        <h6 class="mt-3">Últimos firmantes</h6>
                        <ul class="list-unstyled small mb-0">
                            @forelse ($peticion->firmas->take(5) as $firmante)
                                <li>{{ $firmante->name }}</li>
                            @empty
                                <li class="text-muted">Todavía nadie ha firmado.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
