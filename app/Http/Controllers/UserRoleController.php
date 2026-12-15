<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserRoleController extends Controller
{
    /**
     * GET /api/users/{id}/roles : les rôles d'un user
     */
    public function index(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User non trouvé'], 404);
        }

        return response()->json($user->roles);
    }

    /**
     * POST /api/users/{id}/roles : attribuer un ou plusieurs rôles
     * Body : { "roles": [1, 2] }
     */
    public function store(Request $request, string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User non trouvé'], 404);
        }

        $data = $request->validate([
            'roles'   => 'required|array|min:1',
            'roles.*' => 'integer|exists:role,id_role', // chaque id doit exister dans la table role
        ]);

        // Ajoute les rôles sans retirer ceux que le user a déjà (et sans doublon)
        $user->roles()->syncWithoutDetaching($data['roles']);

        return response()->json([
            'message' => 'Rôle(s) attribué(s) avec succès',
            'roles'   => $user->roles()->get(),
        ]);
    }

    /**
     * DELETE /api/users/{id}/roles/{roleId} : retirer un rôle à un user
     */
    public function destroy(string $id, string $roleId)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User non trouvé'], 404);
        }

        // Supprime seulement la ligne du pivot, pas le rôle lui-même
        $user->roles()->detach($roleId);

        return response()->json(['message' => 'Rôle retiré avec succès']);
    }
}