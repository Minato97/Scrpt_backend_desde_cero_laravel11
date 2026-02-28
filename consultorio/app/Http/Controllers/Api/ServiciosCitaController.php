<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiciosCita;
use App\Http\Requests\StoreServiciosCitaRequest;
use App\Http\Requests\UpdateServiciosCitaRequest;
use Illuminate\Http\JsonResponse;

class ServiciosCitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $servicioscitas = ServiciosCita::query()->with(['servicio', 'cita'])->get();

        return response()->json([
            'success' => true,
            'data' => $servicioscitas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiciosCitaRequest $request): JsonResponse
    {
        $servicioscita = ServiciosCita::create($request->validated());

        // Cargar relaciones
        $serviciosCita->load(['servicio', 'cita']);

        return response()->json([
            'success' => true,
            'message' => 'ServiciosCita created successfully',
            'data' => $servicioscita
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiciosCita $servicioscita): JsonResponse
    {
        // Cargar relaciones
        $serviciosCita->load(['servicio', 'cita']);

        return response()->json([
            'success' => true,
            'data' => $servicioscita
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiciosCitaRequest $request, ServiciosCita $servicioscita): JsonResponse
    {
        $servicioscita->update($request->validated());

        // Recargar relaciones
        $serviciosCita->load(['servicio', 'cita']);

        return response()->json([
            'success' => true,
            'message' => 'ServiciosCita updated successfully',
            'data' => $servicioscita
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiciosCita $servicioscita): JsonResponse
    {
        $servicioscita->delete();

        return response()->json([
            'success' => true,
            'message' => 'ServiciosCita deleted successfully'
        ]);
    }
}
