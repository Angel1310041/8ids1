@extends('adminlte::page')

@section('title', 'Almacén')

@section('content_header')
    <h1>@if($almacen->id == null) Crear Nuevo Almacén @else Editar Almacén @endif</h1>
@stop

@section('content')
{{ Breadcrumbs::render() }}

<div class="card">
    <div class="card-header bg-primary">
        <h3 class="card-title">@if($almacen->id == null) Nuevo Almacén @else Editar Almacén @endif</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('almacen.guardar') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $almacen->id ?? 0 }}">

            <div class="form-group">
                <label>Código</label>
                <input type="text" class="form-control @error('codigo') is-invalid @enderror" id="codigo" name="codigo" value="{{ $almacen->codigo ?? old('codigo') }}" required>
                @error('codigo')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ $almacen->nombre ?? old('nombre') }}" required>
                @error('nombre')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Guardar</button>
            <a href="{{ route('almacen') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop

@section('css')
    {{-- custom css if needed --}}
@stop

@section('js')
    <script> console.log('AdminLTE - Almacén form'); </script>
@stop

