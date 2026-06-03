<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        return Curso::with('docente')->get();
    }

    public function store(Request $request)
    {
        $imagen = null;

        if($request->hasFile('imagen')){
            $imagen = $request->file('imagen')
                ->store('cursos','public');
        }

        return Curso::create([
            'docente_id' => $request->docente_id,
            'nombre' => $request->nombre,
            'ciclo' => $request->ciclo,
            'creditos' => $request->creditos,
            'imagen' => $imagen
        ]);
    }

    public function show($id)
    {
        return Curso::with('docente')
            ->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $curso = Curso::findOrFail($id);

        $curso->update($request->all());

        return $curso;
    }

    public function destroy($id)
    {
        $curso = Curso::findOrFail($id);

        $curso->delete();

        return response()->json([
            'mensaje' => 'Eliminado'
        ]);
    }
}