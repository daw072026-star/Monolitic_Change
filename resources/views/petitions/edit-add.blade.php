@extends('layouts.public')
@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Inicia una petición</h1>

        <form method="POST" action="{{ route('peticiones.store') }}" enctype="multipart/form-data" class="row g-3">
            @csrf

            <div class="col-md-8">
                <label for="titulo" class="form-label">Titulo</label>
                <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                       id="titulo" value="{{ old('titulo') }}">
                @error('titulo')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label for="destinatario" class="form-label">Destinatario</label>
                <input type="text" name="destinatario" class="form-control @error('destinatario') is-invalid @enderror"
                       id="destinatario" value="{{ old('destinatario') }}">
                @error('destinatario')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label for="category" class="form-label">Categoría</label>
                <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('category') == $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('category')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="6"
                          class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label for="file" class="form-label">Imagen</label>
                <input type="file" name="file" id="file" accept="image/*"
                       class="form-control @error('file') is-invalid @enderror">
                @error('file')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <button type="submit" class="btn btn-danger">Enviar petición</button>
            </div>
        </form>
    </div>
@endsection
