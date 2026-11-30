<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destino;

class DeviaToconasDestinosController extends Controller
{
    public function DeviaToconasCrearDestino()
    {
        return view('devia_toconas.destinos.DeviaToconasCrear');
    }

    public function DeviaToconasGuardarDestino(Request $request)
    {
        $request->validate([
            'ciudad' => 'required|string|max:255',
            'descripcion' => 'required|string'
        ]);

        Destino::create([
            'ciudad' => $request->ciudad,
            'descripcion' => $request->descripcion
        ]);

        return redirect()
            ->route('devia_toconas.destinos.crear')
            ->with('success', 'Destino registrado correctamente.');
    }
}