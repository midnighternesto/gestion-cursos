<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;

class DocenteController extends Controller
{
    public function index()
    {
        return Docente::all();
    }

    public function store(Request $request)
    {
        return Docente::create($request->all());
    }

    public function show($id)
    {
        return Docente::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $docente = Docente::findOrFail($id);
        $docente->update($request->all());

        return $docente;
    }

    public function destroy($id)
    {
        Docente::destroy($id);

        return response()->json([
            'mensaje' => 'Eliminado'
        ]);
    }
}