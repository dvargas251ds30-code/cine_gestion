<?php

namespace App\Http\Controllers;

use App\Models\Boleto;
use App\Models\Funcion;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        $ventas = Venta::query()
            ->with(['funcion.pelicula', 'funcion.sala', 'boletos.butaca', 'usuario'])
            ->when(! $usuario->tieneRol('administrador'), fn ($q) => $q->where('user_id', $usuario->id))
            ->latest()
            ->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function store(Request $request, Funcion $funcion)
    {
        $usuario = $request->user();
        $maxBoletos = $usuario->tieneRol('cliente') ? 8 : 20;

        $datos = $request->validate([
            'butacas'     => ['required', 'array', 'min:1', "max:{$maxBoletos}"],
            'butacas.*'   => ['integer', 'exists:butacas,id'],
            'metodo_pago' => ['required', 'in:tarjeta,yape,plin,efectivo'],
        ], [
            'butacas.required' => 'Debes seleccionar al menos una butaca en el mapa.',
            'butacas.max'      => "Solo puedes comprar un máximo de {$maxBoletos} entradas por operación.",
        ]);

        if ($funcion->fecha_hora_inicio->isPast()) {
            return back()->withErrors(['butacas' => 'Esta función ya comenzó y no admite compras.']);
        }

        $yaOcupadas = Boleto::where('funcion_id', $funcion->id)
            ->whereIn('butaca_id', $datos['butacas'])
            ->exists();

        if ($yaOcupadas) {
            return back()->withErrors(['butacas' => 'Una o más butacas seleccionadas acaban de ser ocupadas. Elige otras.']);
        }

        $venta = DB::transaction(function () use ($funcion, $usuario, $datos) {
            $cantidad = count($datos['butacas']);
            $total    = $cantidad * $funcion->precio_base;

            $venta = Venta::create([
                'user_id'    => $usuario->id,
                'funcion_id' => $funcion->id,
                'total'      => $total,
                'estado'     => 'confirmado',
            ]);
foreach ($datos['butacas'] as $butacaId) {
    Boleto::create([
        'venta_id'      => $venta->id,
        'funcion_id'    => $funcion->id,
        'butaca_id'     => $butacaId,
        'codigo_unico'  => 'CP-' . strtoupper(Str::random(10)),
        'precio_pagado' => $funcion->precio_base,
    ]);
}

            return $venta;
        });

        return redirect()->route('ventas.show', $venta)
            ->with('ok', '¡Compra realizada con éxito! Aquí tienes tus entradas.');
    }

    public function show(Request $request, Venta $venta)
    {
        $usuario = $request->user();

        if (! $usuario->tieneRol('administrador') && $venta->user_id !== $usuario->id) {
            abort(403, 'No puedes ver comprobantes de otro usuario.');
        }

        $venta->load(['funcion.pelicula', 'funcion.sala', 'boletos.butaca', 'usuario']);

        return view('ventas.show', compact('venta'));
    }
}