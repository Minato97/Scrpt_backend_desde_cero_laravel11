<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estatus;
use App\Http\Requests\StoreEstatusRequest;
use App\Http\Requests\UpdateEstatusRequest;
use Illuminate\Http\JsonResponse;

class EstatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $estatuss = Estatus::query()->get();

        return response()->json([
            'success' => true,
            'data' => $estatuss
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEstatusRequest $request): JsonResponse
    {
        $estatus = Estatus::create($request->validated());

        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Estatus created successfully',
            'data' => $estatus
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Estatus $estatus): JsonResponse
    {
        // Cargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'data' => $estatus
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEstatusRequest $request, Estatus $estatus): JsonResponse
    {
        $estatus->update($request->validated());

        // Recargar relaciones
        // No hay relaciones para cargar

        return response()->json([
            'success' => true,
            'message' => 'Estatus updated successfully',
            'data' => $estatus
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estatus $estatus): JsonResponse
    {
        $estatus->delete();

        return response()->json([
            'success' => true,
            'message' => 'Estatus deleted successfully'
        ]);
    }
}
