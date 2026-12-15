<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RolePermissionController extends Controller
{
    /**
     * GET /api/roles/{id}/permissions : les permissions d'un rôle
     */
    public function index(string $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json(['message' => 'Rôle non trouvé'], 404);
        }

        return response()->json($role->permissions);
    }

    /**
     * POST /api/roles/{id}/permissions : attribuer une ou plusieurs permissions
     * Body : { "permissions": [1, 2] }
     */
    public function store(Request $request, string $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json(['message' => 'Rôle non trouvé'], 404);
        }

        $data = $request->validate([
            'permissions'   => 'required|array|min:1',
            'permissions.*' => 'integer|exists:permissions,id_permissions',
        ]);

        // Ajoute sans retirer les permissions déjà liées et sans doublon
        $role->permissions()->syncWithoutDetaching($data['permissions']);

        return response()->json([
            'message'     => 'Permission(s) attribuée(s) avec succès',
            'permissions' => $role->permissions()->get(),
        ]);
    }

    /**
     * DELETE /api/roles/{id}/permissions/{permissionId} : retirer une permission d'un rôle
     */
    public function destroy(string $id, string $permissionId)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json(['message' => 'Rôle non trouvé'], 404);
        }

        // Supprime seulement la ligne du pivot role_permission
        $role->permissions()->detach($permissionId);

        return response()->json(['message' => 'Permission retirée avec succès']);
    }
}