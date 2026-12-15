<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vaccin;

class VaccinController extends Controller
{
    /**
     * GET /api/vaccins : lister les vaccins
     */
    public function index()
    {
        return response()->json(Vaccin::all());
    }

    /**
     * POST /api/vaccins : créer un vaccin
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'label_vaccin' => 'required|string|max:128|unique:vaccin,label_vaccin',
            'prix_vaccin'  => 'required|integer|min:0',
        ]);

        $vaccin = Vaccin::create($data);

        return response()->json([
            'message' => 'Vaccin créé avec succès',
            'vaccin'  => $vaccin,
        ], 201);
    }

    /**
     * GET /api/vaccins/{id} : afficher un vaccin avec ses blocs
     */
    public function show(string $id)
    {
        $vaccin = Vaccin::with('blocs')->find($id);

        if (!$vaccin) {
            return response()->json(['message' => 'Vaccin non trouvé'], 404);
        }

        return response()->json($vaccin);
    }

    /**
     * PUT /api/vaccins/{id} : modifier un vaccin
     */
    public function update(Request $request, string $id)
    {
        $vaccin = Vaccin::find($id);

        if (!$vaccin) {
            return response()->json(['message' => 'Vaccin non trouvé'], 404);
        }

        $data = $request->validate([
            'label_vaccin' => "sometimes|string|max:128|unique:vaccin,label_vaccin,{$id},id_vaccin",
            'prix_vaccin'  => 'sometimes|integer|min:0',
        ]);

        $vaccin->update($data);

        return response()->json([
            'message' => 'Vaccin modifié avec succès',
            'vaccin'  => $vaccin,
        ]);
    }

    /**
     * DELETE /api/vaccins/{id} : supprimer un vaccin
     */
    public function destroy(string $id)
    {
        $vaccin = Vaccin::find($id);

        if (!$vaccin) {
            return response()->json(['message' => 'Vaccin non trouvé'], 404);
        }

        $vaccin->delete();

        return response()->json(['message' => 'Vaccin supprimé avec succès']);
    }
}