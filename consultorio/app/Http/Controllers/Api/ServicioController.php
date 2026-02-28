<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use Illuminate\Http\JsonResponse;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $servicios = Servicio::query()->get();

        return response()->json([
            'success' => true,
            'data' => $servicios
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServicioRequest $request): JsonResponse
    {
        $servicio = Servicio::create($request->validated());

        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Servicio created successfully',
            'data' => $servicio
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Servicio $servicio): JsonResponse
    {
        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'data' => $servicio
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServicioRequest $request, Servicio $servicio): JsonResponse
    {
        $servicio->update($request->validated());

        // Recargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Servicio updated successfully',
            'data' => $servicio
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Servicio $servicio): JsonResponse
    {
        $servicio->delete();

        return response()->json([
            'success' => true,
            'message' => 'Servicio deleted successfully'
        ]);
    }
}
