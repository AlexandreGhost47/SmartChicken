<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    /**
     * GET /api/roles : lister les rôles
     */
    public function index()
    {
        return response()->json(Role::all());
    }

    /**
     * POST /api/roles : créer un rôle
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'label_role' => 'required|string|max:128|unique:role,label_role',
        ]);

        $role = Role::create($data);

        return response()->json([
            'message' => 'Rôle créé avec succès',
            'role'    => $role,
        ], 201);
    }

    /**
     * GET /api/roles/{id} : afficher un rôle
     */
    public function show(string $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json(['message' => 'Rôle non trouvé'], 404);
        }

        return response()->json($role);
    }

    /**
     * PUT /api/roles/{id} : modifier un rôle
     */
    public function update(Request $request, string $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json(['message' => 'Rôle non trouvé'], 404);
        }

        $data = $request->validate([
            'label_role' => "sometimes|string|max:128|unique:role,label_role,{$id},id_role",
        ]);

        $role->update($data);

        return response()->json([
            'message' => 'Rôle modifié avec succès',
            'role'    => $role,
        ]);
    }

    /**
     * DELETE /api/roles/{id} : supprimer un rôle
     */
    public function destroy(string $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json(['message' => 'Rôle non trouvé'], 404);
        }

        $role->delete();

        return response()->json(['message' => 'Rôle supprimé avec succès']);
    }
}