<?php

namespace App\Http\Controllers;

use App\Models\productos;
use Illuminate\Http\Request;

class productosController extends Controller
{
    public function create()
    {
        $productos = new productos();
        return view('productos.create', compact('productos'));
    }
    public function edit($id)
    {
        $productos = productos::find($id);
        return view('productos.create', compact('productos'));
    }
    public function destroy($id)
    {
        $producto = productos::find($id);
        $producto->delete();
        return redirect()->route('productos');
    }
    public function store(Request $request)
    {
        if ($request->id==0) {
            $producto = new productos();
        }
        else {
            $producto = productos::find($request->id);
        }
        $producto->codigo = $request->codigo;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->impuesto = $request->impuesto;
        $producto->save();
        return redirect()->route('productos');
        }

    public function index()
    {
        $productos = productos::all();
        return view('productos.index', compact('productos'));
    }
}
