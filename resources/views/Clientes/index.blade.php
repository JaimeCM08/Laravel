@extends('layouts.app')

@section('plugins.Datatables', true)

@section('content')
<div class="container">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<div>
			<h1>Clientes</h1>
			<p style="color: #7f8c8d; margin: 5px 0;">Gestiona tu base de datos de clientes</p>
		</div>
		<a href="{{ route('clientes.create') }}" class="btn btn-primary">+ Nuevo Cliente</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">✓ {{ session('success') }}</div>
	@endif

	@if(isset($clientes) && $clientes->count())
		<div class="card">
			<div class="card-body">
				<table id="tabla-clientes" class="table table-striped table-bordered">
					<thead>
						<tr>
							<th>ID</th>
							<th>Foto</th>
							<th>Nombre Completo</th>
							<th>Email</th>
							<th>Teléfono</th>
							<th style="width: 250px;">Acciones</th>
						</tr>
					</thead>
					<tbody>
						@foreach($clientes as $cliente)
							<tr>
								<td><strong>#{{ $cliente->id }}</strong></td>
								<td>
									@if($cliente->foto)
										<img src="{{ asset('storage/' . $cliente->foto) }}" alt="Foto cliente" style="width: 48px; height: 48px; object-fit: cover; border-radius: 50%;">
									@else
										<span class="text-muted">Sin foto</span>
									@endif
								</td>
								<td>{{ $cliente->nombre ?? $cliente->name ?? 'N/A' }} {{ $cliente->apellido ?? '' }}</td>
								<td>{{ $cliente->email ?? 'N/A' }}</td>
								<td>{{ $cliente->telefono ?? 'N/A' }}</td>
								<td>
									<a href="{{ route('clientes.show', $cliente->id) }}" class="btn btn-sm btn-info">Ver</a>
									<a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-warning">Editar</a>
									@if(auth()->user()?->isAdmin())
										<form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar cliente?')">
											@csrf
											@method('DELETE')
											<button class="btn btn-sm btn-danger">Eliminar</button>
										</form>
									@endif
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
				<div class="mt-3 d-flex justify-content-center">
					{{ $clientes->links() }}
				</div>
			</div>
		</div>

	@else
		<div class="card">
			<div class="card-body" style="text-align: center; padding: 50px;">
				<p style="font-size: 1.1rem; color: #7f8c8d;">No hay clientes registrados.</p>
				<a href="{{ route('clientes.create') }}" class="btn btn-primary mt-3">Crear primer cliente</a>
			</div>
		</div>
	@endif
</div>

@endsection

@push('js')
<script>
	$(function () {
		$('#tabla-clientes').DataTable({
			paging: false,
			info: false,
			language: {
				search: 'Buscar:',
				zeroRecords: 'No hay coincidencias',
				infoEmpty: 'Sin registros'
			}
		});
	});
</script>
@endpush
