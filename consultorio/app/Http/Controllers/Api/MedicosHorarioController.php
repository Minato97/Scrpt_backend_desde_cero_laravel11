<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicosHorario;
use App\Http\Requests\StoreMedicosHorarioRequest;
use App\Http\Requests\UpdateMedicosHorarioRequest;
use Illuminate\Http\JsonResponse;

class MedicosHorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $medicoshorarios = MedicosHorario::query()->with(['horario', 'medico'])->get();

        return response()->json([
            'success' => true,
            'data' => $medicoshorarios
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMedicosHorarioRequest $request): JsonResponse
    {
        $medicoshorario = MedicosHorario::create($request->validated());

        // Cargar relaciones
        $medicosHorario->load(['horario', 'medico']);

        return response()->json([
            'success' => true,
            'message' => 'MedicosHorario created successfully',
            'data' => $medicoshorario
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicosHorario $medicoshorario): JsonResponse
    {
        // Cargar relaciones
        $medicosHorario->load(['horario', 'medico']);

        return response()->json([
            'success' => true,
            'data' => $medicoshorario
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicosHorarioRequest $request, MedicosHorario $medicoshorario): JsonResponse
    {
        $medicoshorario->update($request->validated());

        // Recargar relaciones
        $medicosHorario->load(['horario', 'medico']);

        return response()->json([
            'success' => true,
            'message' => 'MedicosHorario updated successfully',
            'data' => $medicoshorario
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicosHorario $medicoshorario): JsonResponse
    {
        $medicoshorario->delete();

        return response()->json([
            'success' => true,
            'message' => 'MedicosHorario deleted successfully'
        ]);
    }
}
