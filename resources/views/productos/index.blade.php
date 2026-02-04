@extends('adminlte::page')

@section('title', 'Productos')

@section('content_header')
    <h1>Listado de Productos</h1>
@stop

@section('content')
{{ Breadcrumbs::render() }}

<div class="card mb-4">
    <div class="card-header bg-success">
        <a href="{{ route('productos.nuevo') }}" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Nuevo Producto
        </a>
    </div>
</div>

<table class="table table-striped table-hover">
  <thead class="table-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Código</th>
      <th scope="col">Descripción</th>
      <th scope="col">Precio</th>
      <th scope="col">Impuesto (%)</th>
      <th scope="col">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($productos as $producto)
    
    <tr>
      <th scope="row">{{ $producto->id }}</th>
      <td>{{ $producto->codigo }}</td>
      <td>{{ $producto->descripcion }}</td>
      <td>{{ $producto->precio }}</td>
      <td>{{ $producto->impuesto }}</td>
      <td>
      <a href="{{ route('productos.editar', $producto->id) }}" class="btn btn-primary">Editar</a>
      <form action="{{ route('productos.eliminar', $producto->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
      <button class="btn btn-danger">Eliminar</button>
      </form>
    </td>
    </tr>
    
    @endforeach
  </tbody>
</table>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop