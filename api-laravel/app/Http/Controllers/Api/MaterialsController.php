<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Material;

class MaterialsController extends Controller
{
    // Mostrar listado de materiales
    public function index()
    {
        $materials = Material::with(['supplier', 'category'])->get();

        if ($materials->isEmpty()) {
            return response()->json([
                "status" => "error",
                "message" => "No se encontraron materiales"
            ], 200);
        }

        return response()->json($materials, 200);
    }

    // Crear un nuevo material
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'=> 'required|string|max:150',
            'type'=> 'required|string|max:150',
            'price'=> 'required|numeric',
            'unit'=> 'required|string|max:50',
            'stock'=> 'required|integer',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos incorrectos',
                'error' => $validator->errors()
            ], 400);
        }

        $material = Material::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Material creado con éxito',
            'data' => $material
        ], 201);
    }

    // Mostrar un material por ID
    public function show(string $id)
    {
        $material = Material::with(['supplier', 'category'])->find($id);

        if (!$material) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Material no encontrado'
            ], 404);
        }

        return response()->json($material, 200);
    }

    // Actualizar completamente un material
    public function update(Request $request, string $id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Material no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'=> 'required|string|max:150',
            'type'=> 'required|string|max:150',
            'price'=> 'required|numeric',
            'unit'=> 'required|string|max:50',
            'stock'=> 'required|integer',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Error al validar los datos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $material->update($request->all());

        return response()->json([
            'status'=> 'success',
            'message'=> 'Material actualizado con éxito',
            'data'=> $material
        ], 200);
    }

    // Actualizar parcialmente un material 
    public function updatePartial(Request $request, string $id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Material no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'=> 'sometimes|string|max:150',
            'type'=> 'sometimes|string|max:150',
            'price'=> 'sometimes|numeric',
            'unit'=> 'sometimes|string|max:50',
            'stock'=> 'sometimes|integer',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Error al validar los datos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $material->update($request->all());

        return response()->json([
            'status'=> 'success',
            'message'=> 'Material actualizado parcialmente con éxito',
            'data'=> $material
        ], 200);
    }

    // Eliminar un material
    public function destroy(string $id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Material no encontrado'
            ], 404);
        }

        $material->delete();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Material eliminado'
        ], 200);
    }
}
