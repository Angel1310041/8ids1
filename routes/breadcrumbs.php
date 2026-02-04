<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Breadcrumb para Home
Breadcrumbs::for('home', function (BreadcrumbTrail $trail) {
    $trail->push('Home', route('home'));
});

// Productos
Breadcrumbs::for('productos', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Productos', route('productos'));
});

Breadcrumbs::for('productos.nuevo', function (BreadcrumbTrail $trail) {
    $trail->parent('productos');
    $trail->push('Nuevo Producto');
});

Breadcrumbs::for('productos.editar', function (BreadcrumbTrail $trail, $producto) {
    $trail->parent('productos');
    $trail->push('Editar: ' . $producto->descripcion, route('productos.editar', $producto));
});

// Almacén
Breadcrumbs::for('almacen', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Almacenes', route('almacen'));
});

Breadcrumbs::for('almacen.crear', function (BreadcrumbTrail $trail) {
    $trail->parent('almacen');
    $trail->push('Crear Almacén');
});

Breadcrumbs::for('almacen.editar', function (BreadcrumbTrail $trail, $almacen) {
    $trail->parent('almacen');
    $trail->push('Editar: ' . $almacen->nombre, route('almacen.editar', $almacen));
});
