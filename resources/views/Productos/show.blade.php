@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detalles del Producto</div>

                <div class="card-body">
                    <p>
                        <strong>Foto:</strong><br>
                        @if($producto->foto)
                            <img src="{{ asset('storage/' . $producto->foto) }}" alt="Foto del producto" style="width: 140px; height: 140px; object-fit: cover; border-radius: 8px;">
                        @else
                            <span>Sin foto</span>
                        @endif
                    </p>

                    <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
                    <p><strong>Descripción:</strong> {{ $producto->descripcion ?? 'N/A' }}</p>
                    <p><strong>Precio:</strong> {{ $producto->precio }}</p>
                    <p><strong>Stock:</strong> {{ $producto->stock }}</p>
                    <p>
                        <strong>Ficha PDF:</strong>
                        @if($producto->ficha_pdf)
                            <a href="{{ asset('storage/' . $producto->ficha_pdf) }}" target="_blank">Abrir ficha técnica</a>
                        @else
                            <span>Sin archivo</span>
                        @endif
                    </p>

                    <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">Editar</a>
                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
