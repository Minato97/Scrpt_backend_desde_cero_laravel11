<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use App\Http\Requests\StoreHorarioRequest;
use App\Http\Requests\UpdateHorarioRequest;
use Illuminate\Http\JsonResponse;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $horarios = Horario::query()->get();

        return response()->json([
            'success' => true,
            'data' => $horarios
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHorarioRequest $request): JsonResponse
    {
        $horario = Horario::create($request->validated());

        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Horario created successfully',
            'data' => $horario
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Horario $horario): JsonResponse
    {
        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'data' => $horario
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHorarioRequest $request, Horario $horario): JsonResponse
    {
        $horario->update($request->validated());

        // Recargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Horario updated successfully',
            'data' => $horario
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Horario $horario): JsonResponse
    {
        $horario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Horario deleted successfully'
        ]);
    }
}
