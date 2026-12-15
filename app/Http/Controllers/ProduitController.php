<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    /**
     * GET /api/produits : lister les produits (avec leur bloc)
     */
    public function index()
    {
        // with() charge le bloc de chaque produit en une seule requête supplémentaire
        return response()->json(Produit::with('bloc')->get());
    }

    /**
     * POST /api/produits : créer un produit
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'label_produits'       => 'required|string|max:128',
            'description_produits' => 'required|string|max:255',
            'type_produits'        => 'required|string|max:50',
            'quantite_produits'    => 'required|integer|min:0',
            'prix_produits'        => 'required|numeric|min:0',
            'id_user'              => 'required|integer|exists:user,id_user',
            'id_bloc'              => 'required|integer|exists:bloc,id_bloc',
        ]);

        $produit = Produit::create($data);

        return response()->json([
            'message' => 'Produit créé avec succès',
            'produit' => $produit,
        ], 201);
    }

    /**
     * GET /api/produits/{id} : afficher un produit avec son bloc et son user
     */
    public function show(string $id)
    {
        $produit = Produit::with(['bloc', 'user'])->find($id);

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json($produit);
    }

    /**
     * PUT /api/produits/{id} : modifier un produit
     */
    public function update(Request $request, string $id)
    {
        $produit = Produit::find($id);

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        $data = $request->validate([
            'label_produits'       => 'sometimes|string|max:128',
            'description_produits' => 'sometimes|string|max:255',
            'type_produits'        => 'sometimes|string|max:50',
            'quantite_produits'    => 'sometimes|integer|min:0',
            'prix_produits'        => 'sometimes|numeric|min:0',
            'id_user'              => 'sometimes|integer|exists:user,id_user',
            'id_bloc'              => 'sometimes|integer|exists:bloc,id_bloc',
        ]);

        $produit->update($data);

        return response()->json([
            'message' => 'Produit modifié avec succès',
            'produit' => $produit,
        ]);
    }

    /**
     * DELETE /api/produits/{id} : supprimer un produit
     */
    public function destroy(string $id)
    {
        $produit = Produit::find($id);

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        $produit->delete();

        return response()->json(['message' => 'Produit supprimé avec succès']);
    }
}