<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destino;

class DeviaToconasDestinosController extends Controller
{
    public function create()
    {
        return view('devia_toconas.destinos.create');
    }

    public function store(Request $request)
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
            ->route('devia.destinos.create')
            ->with('success', 'Destino registrado correctamente.');
    }
}