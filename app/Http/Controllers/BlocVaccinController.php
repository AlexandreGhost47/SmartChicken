<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bloc;

class BlocVaccinController extends Controller
{
    /**
     * GET /api/blocs/{id}/vaccins : les vaccins d'un bloc
     */
    public function index(string $id)
    {
        $bloc = Bloc::find($id);

        if (!$bloc) {
            return response()->json(['message' => 'Bloc non trouvé'], 404);
        }

        return response()->json($bloc->vaccins);
    }

    /**
     * POST /api/blocs/{id}/vaccins : attribuer un ou plusieurs vaccins
     * Body : { "vaccins": [1, 2] }
     */
    public function store(Request $request, string $id)
    {
        $bloc = Bloc::find($id);

        if (!$bloc) {
            return response()->json(['message' => 'Bloc non trouvé'], 404);
        }

        $data = $request->validate([
            'vaccins'   => 'required|array|min:1',
            'vaccins.*' => 'integer|exists:vaccin,id_vaccin', // chaque id doit exister dans la table vaccin
        ]);

        // Ajoute sans retirer les vaccins déjà liés et sans doublon
        $bloc->vaccins()->syncWithoutDetaching($data['vaccins']);

        return response()->json([
            'message' => 'Vaccin(s) attribué(s) avec succès',
            'vaccins' => $bloc->vaccins()->get(),
        ]);
    }

    /**
     * DELETE /api/blocs/{id}/vaccins/{vaccinId} : retirer un vaccin d'un bloc
     */
    public function destroy(string $id, string $vaccinId)
    {
        $bloc = Bloc::find($id);

        if (!$bloc) {
            return response()->json(['message' => 'Bloc non trouvé'], 404);
        }

        // Supprime seulement la ligne du pivot bloc_vaccin
        $bloc->vaccins()->detach($vaccinId);

        return response()->json(['message' => 'Vaccin retiré avec succès']);
    }
}