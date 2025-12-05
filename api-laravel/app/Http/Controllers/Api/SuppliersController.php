<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Supplier;

class SuppliersController extends Controller
{
    // Mostrar listado de proveedores
    public function index()
    {
        $Suppliers = Supplier::all();

        if ($Suppliers->isEmpty()) {
            return response()->json([
                "status" => "error",
                "message" => "No se encontraron proveedores"
            ], 200);
        }

        return response()->json($Suppliers, 200);
    }

    // Crear un nuevo proveedor
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'=> 'required',
            'email'=> 'nullable|email',
            'phone'=> 'nullable',
            'address'=> 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos incorrectos',
                'error' => $validator->errors()
            ], 400);
        }

        $Supplier = Supplier::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'phone'=> $request->phone,
            'address'=> $request->address,
        ]);

        if (!$Supplier) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Error al crear el proveedor'
            ], 500);
        }

        return response()->json($Supplier, 200);
    }

    // Mostrar un proveedor por ID
    public function show(string $id)
    {
        $Supplier = Supplier::find($id);

        if (!$Supplier) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Proveedor no encontrado'
            ], 404);
        }

        return response()->json($Supplier, 200);
    }

    // Actualizar completamente un proveedor
    public function update(Request $request, string $id)
    {
        $Supplier = Supplier::find($id);

        if (!$Supplier) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Proveedor no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'=> 'required',
            'email'=> 'nullable|email',
            'phone'=> 'nullable',
            'address'=> 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Error al validar los datos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $Supplier->name = $request->name;
        $Supplier->email = $request->email;
        $Supplier->phone = $request->phone;
        $Supplier->address = $request->address;

        $Supplier->save();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Proveedor actualizado con éxito',
            'data'=> $Supplier
        ], 200);
    }

    // Actualizar parcialmente un proveedor (PATCH)
    public function updatePartial(Request $request, string $id)
    {
        $Supplier = Supplier::find($id);

        if (!$Supplier) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Proveedor no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'email'=> 'nullable|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Error al validar los datos',
                'errors'=> $validator->errors()
            ], 400);
        }

        if ($request->has('name')) $Supplier->name = $request->name;
        if ($request->has('email')) $Supplier->email = $request->email;
        if ($request->has('phone')) $Supplier->phone = $request->phone;
        if ($request->has('address')) $Supplier->address = $request->address;

        $Supplier->save();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Proveedor actualizado parcialmente con éxito',
            'data'=> $Supplier
        ], 200);
    }

    // Eliminar un proveedor
    public function destroy(string $id)
    {
        $Supplier = Supplier::find($id);

        if (!$Supplier) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Proveedor no encontrado'
            ], 404);
        }

        $Supplier->delete();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Proveedor eliminado'
        ], 200);
    }
}
