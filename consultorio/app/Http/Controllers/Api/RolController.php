<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Http\Requests\StoreRolRequest;
use App\Http\Requests\UpdateRolRequest;
use Illuminate\Http\JsonResponse;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $rols = Rol::query()->get();

        return response()->json([
            'success' => true,
            'data' => $rols
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRolRequest $request): JsonResponse
    {
        $rol = Rol::create($request->validated());

        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Rol created successfully',
            'data' => $rol
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Rol $rol): JsonResponse
    {
        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'data' => $rol
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRolRequest $request, Rol $rol): JsonResponse
    {
        $rol->update($request->validated());

        // Recargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Rol updated successfully',
            'data' => $rol
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rol $rol): JsonResponse
    {
        $rol->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rol deleted successfully'
        ]);
    }
}
