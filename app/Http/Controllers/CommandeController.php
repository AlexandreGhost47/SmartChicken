<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;

class CommandeController extends Controller
{
    /**
     * GET /api/commandes : lister les commandes (avec leur user)
     */
    public function index()
    {
        return response()->json(Commande::with('user')->get());
    }

    /**
     * POST /api/commandes : créer une commande
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'date_commande'   => 'required|date',
            'total_commande'  => 'required|integer|min:0',
            'statut_commande' => 'required|string|max:50',
            'id_user'         => 'required|integer|exists:user,id_user',
        ]);

        $commande = Commande::create($data);

        return response()->json([
            'message'  => 'Commande créée avec succès',
            'commande' => $commande,
        ], 201);
    }

    /**
     * GET /api/commandes/{id} : afficher une commande avec son user
     */
    public function show(string $id)
    {
        $commande = Commande::with('user')->find($id);

        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        return response()->json($commande);
    }

    /**
     * PUT /api/commandes/{id} : modifier une commande
     */
    public function update(Request $request, string $id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $data = $request->validate([
            'date_commande'   => 'sometimes|date',
            'total_commande'  => 'sometimes|integer|min:0',
            'statut_commande' => 'sometimes|string|max:50',
            'id_user'         => 'sometimes|integer|exists:user,id_user',
        ]);

        $commande->update($data);

        return response()->json([
            'message'  => 'Commande modifiée avec succès',
            'commande' => $commande,
        ]);
    }

    /**
     * DELETE /api/commandes/{id} : supprimer une commande
     */
    public function destroy(string $id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $commande->delete();

        return response()->json(['message' => 'Commande supprimée avec succès']);
    }
}