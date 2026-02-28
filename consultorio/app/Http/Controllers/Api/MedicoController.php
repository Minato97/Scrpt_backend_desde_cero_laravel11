<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medico;
use App\Http\Requests\StoreMedicoRequest;
use App\Http\Requests\UpdateMedicoRequest;
use Illuminate\Http\JsonResponse;

class MedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $medicos = Medico::query()->with(['estatus'])->get();

        return response()->json([
            'success' => true,
            'data' => $medicos
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMedicoRequest $request): JsonResponse
    {
        $medico = Medico::create($request->validated());

        // Cargar relaciones
        $medico->load(['estatus']);

        return response()->json([
            'success' => true,
            'message' => 'Medico created successfully',
            'data' => $medico
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Medico $medico): JsonResponse
    {
        // Cargar relaciones
        $medico->load(['estatus']);

        return response()->json([
            'success' => true,
            'data' => $medico
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicoRequest $request, Medico $medico): JsonResponse
    {
        $medico->update($request->validated());

        // Recargar relaciones
        $medico->load(['estatus']);

        return response()->json([
            'success' => true,
            'message' => 'Medico updated successfully',
            'data' => $medico
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medico $medico): JsonResponse
    {
        $medico->delete();

        return response()->json([
            'success' => true,
            'message' => 'Medico deleted successfully'
        ]);
    }
}
