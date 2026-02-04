@extends('adminlte::page')

@section('title', 'Nuevo Producto')

@section('content_header')
    <h1>Nuevo Producto</h1>
@stop

@section('content')
{{ Breadcrumbs::render() }}

<div class="card">
    <div class="card-header bg-primary">
        <h3 class="card-title">Registrar Producto</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('productos.guardar') }}" method="POST">
            <input type="hidden" name="id" value="{{ $productos->id ?? '' }}">
            @csrf

            <div class="form-group">
                <label>Código</label>
                <input type="text" value="{{ $productos->codigo ?? old('codigo') }}" name="codigo" class="form-control"  required>
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <input type="text" value="{{ $productos->descripcion ?? old('descripcion') }}" name="descripcion" class="form-control"  required>
            </div>

            <div class="form-group">
                <label>Precio</label>
                <input type="number" step="0.01" value="{{ $productos->precio ?? old('precio') }}" name="precio" class="form-control"  required>
            </div>

            <div class="form-group">
                <label>Porcentaje (%)</label>
                <input type="number" value="{{ $productos->impuesto ?? old('impuesto') }}" step="0.01" name="impuesto" class="form-control"  required>
            </div>

            <button type="submit" class="btn btn-success btn-block">
                <i class="fas fa-save"></i> Guardar
            </button>
        </form>
    </div>
</div>
@stop
