@extends('adminlte::page')

@section('title', 'Rutas Disponibles')

@section('content_header')
    <h1>Listado de Rutas con Breadcrumbs</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header bg-info">
        <h3 class="card-title"><i class="fas fa-sitemap"></i> Navegación del Sistema</h3>
    </div>

    <div class="card-body">
        <div class="row">
            <!-- Productos -->
            <div class="col-md-6 mb-4">
                <div class="card border-primary">
                    <div class="card-header bg-primary">
                        <h5 class="mb-0"><i class="fas fa-box"></i> Módulo de Productos</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="{{ route('productos') }}" class="text-decoration-none">
                                    <i class="fas fa-list"></i> Listado de Productos
                                </a>
                                <small class="text-muted d-block">Home → Productos</small>
                            </li>
                            <li class="list-group-item">
                                <a href="{{ route('productos.nuevo') }}" class="text-decoration-none">
                                    <i class="fas fa-plus"></i> Nuevo Producto
                                </a>
                                <small class="text-muted d-block">Home → Productos → Nuevo Producto</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Almacenes -->
            <div class="col-md-6 mb-4">
                <div class="card border-success">
                    <div class="card-header bg-success">
                        <h5 class="mb-0"><i class="fas fa-warehouse"></i> Módulo de Almacenes</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="{{ route('almacen') }}" class="text-decoration-none">
                                    <i class="fas fa-list"></i> Listado de Almacenes
                                </a>
                                <small class="text-muted d-block">Home → Almacenes</small>
                            </li>
                            <li class="list-group-item">
                                <a href="{{ route('almacen.crear') }}" class="text-decoration-none">
                                    <i class="fas fa-plus"></i> Crear Almacén
                                </a>
                                <small class="text-muted d-block">Home → Almacenes → Crear Almacén</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información de Breadcrumbs -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>¿Qué son los breadcrumbs?</strong></p>
                        <p>Los breadcrumbs (migas de pan) son una herramienta de navegación que muestra la estructura jerárquica de tu sitio web. Permiten a los usuarios entender dónde están y navegar fácilmente hacia secciones superiores.</p>
                        
                        <p class="mt-3"><strong>✓ Breadcrumbs implementados en:</strong></p>
                        <ul>
                            <li>Listado de Productos</li>
                            <li>Nuevo/Editar Producto</li>
                            <li>Listado de Almacenes</li>
                            <li>Crear/Editar Almacén</li>
                        </ul>
                        
                        <p class="mt-3"><strong>💡 Cómo usar:</strong></p>
                        <p>Navega a cualquiera de las secciones anteriores y verás los breadcrumbs en la parte superior de cada página, facilitando la navegación.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
    <style>
        .list-group-item {
            padding: 1rem;
        }
        .list-group-item a {
            font-weight: 500;
            color: #333;
        }
        .list-group-item a:hover {
            color: #007bff;
        }
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
@stop
@stop
