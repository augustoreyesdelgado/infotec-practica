<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Recuperar todos los productos
        $productos = Producto::all();

        $respuesta = [
            'productos' => $productos,
            'status' => 200,
        ];
        return response()->json($respuesta);
    }

    public function sumar(Request $request)
    {
        $a = $request->input('a');
        $b = $request->input('b');
        $suma = $a + $b;
        return response()->json(['resultado' => $suma]);
    }

    public function agregarImpuesto(Request $request)
    {

        $request->validate([
            'id' => 'required|integer|exists:productos,id',
            'impuesto' => 'required|numeric|min:0',
        ]);

        $productos = Producto::find($request->id);

        /// calcular el nuevo precio con el impuesto
        $nuevoPrecio = $productos->precio;
        $nuevoPrecio += $nuevoPrecio * ($request->impuesto / 100);
        $productos->precio = $nuevoPrecio;
        // $productos->save();

        return response()->json([
        'mensaje' => 'Impuesto agregado correctamente',
        'producto' => $productos,
        'status' => 200
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        //
    }
}
