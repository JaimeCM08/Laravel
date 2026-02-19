@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Producto</div>

                <div class="card-body">
                    <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="nombre">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $producto->nombre) }}" required>
                            @error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="descripcion">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="precio">Precio</label>
                            <input type="number" step="0.01" name="precio" id="precio" class="form-control @error('precio') is-invalid @enderror" value="{{ old('precio', $producto->precio) }}" required>
                            @error('precio')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="stock">Stock</label>
                            <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $producto->stock) }}" required>
                            @error('stock')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="foto">Foto del producto</label>
                            <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                            @error('foto')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            @if($producto->foto)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $producto->foto) }}" alt="Foto actual" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;">
                                </div>
                            @endif
                        </div>

                        <div class="form-group mb-3">
                            <label for="ficha_pdf">Ficha técnica (PDF)</label>
                            <input type="file" name="ficha_pdf" id="ficha_pdf" class="form-control @error('ficha_pdf') is-invalid @enderror" accept="application/pdf">
                            @error('ficha_pdf')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            @if($producto->ficha_pdf)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $producto->ficha_pdf) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Ver PDF actual</a>
                                </div>
                            @endif
                        </div>

                        <button class="btn btn-primary">Actualizar</button>
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
