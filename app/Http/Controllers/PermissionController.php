<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;

class PermissionController extends Controller
{
    /**
     * GET /api/permissions : lister les permissions
     */
    public function index()
    {
        return response()->json(Permission::all());
    }

    /**
     * POST /api/permissions : créer une permission
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'label_permissions' => 'required|string|max:128|unique:permissions,label_permissions',
        ]);

        $permission = Permission::create($data);

        return response()->json([
            'message'    => 'Permission créée avec succès',
            'permission' => $permission,
        ], 201);
    }

    /**
     * GET /api/permissions/{id} : afficher une permission avec ses rôles
     */
    public function show(string $id)
    {
        $permission = Permission::with('roles')->find($id);

        if (!$permission) {
            return response()->json(['message' => 'Permission non trouvée'], 404);
        }

        return response()->json($permission);
    }

    /**
     * PUT /api/permissions/{id} : modifier une permission
     */
    public function update(Request $request, string $id)
    {
        $permission = Permission::find($id);

        if (!$permission) {
            return response()->json(['message' => 'Permission non trouvée'], 404);
        }

        $data = $request->validate([
            'label_permissions' => "sometimes|string|max:128|unique:permissions,label_permissions,{$id},id_permissions",
        ]);

        $permission->update($data);

        return response()->json([
            'message'    => 'Permission modifiée avec succès',
            'permission' => $permission,
        ]);
    }

    /**
     * DELETE /api/permissions/{id} : supprimer une permission
     */
    public function destroy(string $id)
    {
        $permission = Permission::find($id);

        if (!$permission) {
            return response()->json(['message' => 'Permission non trouvée'], 404);
        }

        $permission->delete();

        return response()->json(['message' => 'Permission supprimée avec succès']);
    }
}