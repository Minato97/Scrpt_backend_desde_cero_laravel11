<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;
use Illuminate\Http\JsonResponse;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $citas = Cita::query()->with(['medico', 'cliente', 'estatus'])->get();

        return response()->json([
            'success' => true,
            'data' => $citas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCitaRequest $request): JsonResponse
    {
        $cita = Cita::create($request->validated());

        // Cargar relaciones
        $cita->load(['medico', 'cliente', 'estatus']);

        return response()->json([
            'success' => true,
            'message' => 'Cita created successfully',
            'data' => $cita
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cita $cita): JsonResponse
    {
        // Cargar relaciones
        $cita->load(['medico', 'cliente', 'estatus']);

        return response()->json([
            'success' => true,
            'data' => $cita
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCitaRequest $request, Cita $cita): JsonResponse
    {
        $cita->update($request->validated());

        // Recargar relaciones
        $cita->load(['medico', 'cliente', 'estatus']);

        return response()->json([
            'success' => true,
            'message' => 'Cita updated successfully',
            'data' => $cita
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita): JsonResponse
    {
        $cita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cita deleted successfully'
        ]);
    }
}
