<?php
namespace App\Http\Controllers;

use App\Models\Ponentes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PonentesController extends Controller
{
    public function index()
    {
        $ponentes = Ponentes::with('evento')->get();
        return response()->json([
            'ponentes' => $ponentes,
            'status'   => 200
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre'      => 'required|string',
            'biografia'   => 'required|string',
            'especialidad'=> 'required|string',
            'evento_id'   => 'required|exists:eventos,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos inválidos',
                'errors'  => $validator->errors(),
                'status'  => 400,
            ], 400);
        }

        $ponente = Ponentes::create($request->all());

        return response()->json([
            'ponente' => $ponente,
            'status'  => 201,
        ], 201);
    }

    public function show($id)
    {
        $ponente = Ponentes::with('evento')->find($id);

        if (!$ponente) {
            return response()->json([
                'message' => 'Ponente no encontrado',
                'status'  => 404,
            ], 404);
        }

        return response()->json([
            'ponente' => $ponente,
            'status'  => 200,
        ]);
    }

    public function update(Request $request, $id)
    {
        $ponente = Ponentes::find($id);

        if (!$ponente) {
            return response()->json([
                'message' => 'Ponente no encontrado',
                'status'  => 404,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre'      => 'required|string',
            'biografia'   => 'required|string',
            'especialidad'=> 'required|string',
            'evento_id'   => 'required|exists:eventos,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos inválidos',
                'errors'  => $validator->errors(),
                'status'  => 400,
            ], 400);
        }

        $ponente->update($request->all());

        return response()->json([
            'ponente' => $ponente,
            'status'  => 200,
        ]);
    }

    public function destroy($id)
    {
        $ponente = Ponentes::find($id);

        if (!$ponente) {
            return response()->json([
                'message' => 'Ponente no encontrado',
                'status'  => 404,
            ], 404);
        }

        $ponente->delete();

        return response()->json([
            'message' => 'Ponente eliminado',
            'status'  => 200,
        ]);
    }
}
