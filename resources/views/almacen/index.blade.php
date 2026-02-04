@extends('adminlte::page')

@section('title', 'Almacenes')

@section('content_header')
    <h1>Listado de Almacenes</h1>
@stop

@section('content')
{{ Breadcrumbs::render() }}

<div class="card">
    <div class="card-header bg-primary">
        <h3 class="card-title">Listado de Almacenes</h3>
        <div class="card-tools">
            <a href="{{ route('almacen.crear') }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Nuevo Almacén</a>
        </div>
    </div>

    <div class="card-body">
        @if($almacenes->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No hay almacenes registrados. ¡Crea uno nuevo!
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($almacenes as $almacen)
                            <tr>
                                <td>{{ $almacen->id }}</td>
                                <td>{{ $almacen->codigo }}</td>
                                <td>{{ $almacen->nombre }}</td>
                                <td>
                                    <a href="{{ route('almacen.editar', $almacen->id) }}" class="btn btn-primary btn-sm">Editar</a>
                                    <form action="{{ route('almacen.eliminar', $almacen->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@stop

@section('css')
    {{-- custom css if needed --}}
@stop

@section('js')
    <script> console.log('AdminLTE - Almacenes'); </script>
@stop

