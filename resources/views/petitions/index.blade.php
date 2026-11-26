@extends('layouts.public')
@section('content')
    <div class="container">
        @if (request()->routeIs('peticiones.mine'))
            <h1 class="my-4">Mis peticiones</h1>
        @elseif (request()->routeIs('peticiones.peticionesfirmadas'))
            <h1 class="my-4">Peticiones firmadas</h1>
        @else
            <h1 class="my-4">Descubrir peticiones</h1>
        @endif

        <section>
            @forelse ($peticiones as $petition)

                <div class="row justify-content-center mb-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-lg-3 col-xl-3 mb-4 mb-lg-0">
                                        @if ($petition->files()->first())
                                            <img class="card-img-top img-responsive rounded"
                                                 src="{{ asset('peticiones/'.$petition->files()->first()->name) }}"
                                                 alt="{{ $petition->titulo }}">
                                        @endif
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-xl-6">
                                        <h4 class="card-title">{{ $petition->titulo }}</h4>
                                        @if ($petition->estado === 'pendiente')
                                            <span class="badge bg-warning text-dark mb-2">Pendiente</span>
                                        @endif
                                        <p class="card-text">{{ \Illuminate\Support\Str::limit($petition->descripcion, 200) }}</p>
                                        <p class="type-s ptx"><span><strong>{{ $petition->firmantes }} personas han firmado</strong> <span
                                                    class="type-weak">de un objetivo de 300.000 firmas</span></span></p>
                                        <a href="{{ route('peticiones.show', $petition->id) }}" class="btn btn-danger">Entrar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No hay peticiones para mostrar.</p>
            @endforelse
        </section>

        {{-- Paginación --}}
        <div class="d-flex justify-content-center mt-4">
            {!! $peticiones->links() !!}
        </div>
    </div>

@endsection
