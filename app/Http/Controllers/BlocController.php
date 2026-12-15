<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bloc;

class BlocController extends Controller
{
    /**
     * GET /api/blocs : lister les blocs
     */
    public function index()
    {
        return response()->json(Bloc::all());
    }

    /**
     * POST /api/blocs : créer un bloc
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'label_bloc' => 'required|string|max:128|unique:bloc,label_bloc',
        ]);

        $bloc = Bloc::create($data);

        return response()->json([
            'message' => 'Bloc créé avec succès',
            'bloc'    => $bloc,
        ], 201);
    }

    /**
     * GET /api/blocs/{id} : afficher un bloc avec ses vaccins et ses produits
     */
    public function show(string $id)
    {
        // with() charge les relations en même temps que le bloc
        $bloc = Bloc::with(['vaccins', 'produits'])->find($id);

        if (!$bloc) {
            return response()->json(['message' => 'Bloc non trouvé'], 404);
        }

        return response()->json($bloc);
    }

    /**
     * PUT /api/blocs/{id} : modifier un bloc
     */
    public function update(Request $request, string $id)
    {
        $bloc = Bloc::find($id);

        if (!$bloc) {
            return response()->json(['message' => 'Bloc non trouvé'], 404);
        }

        $data = $request->validate([
            'label_bloc' => "sometimes|string|max:128|unique:bloc,label_bloc,{$id},id_bloc",
        ]);

        $bloc->update($data);

        return response()->json([
            'message' => 'Bloc modifié avec succès',
            'bloc'    => $bloc,
        ]);
    }

    /**
     * DELETE /api/blocs/{id} : supprimer un bloc
     */
    public function destroy(string $id)
    {
        $bloc = Bloc::find($id);

        if (!$bloc) {
            return response()->json(['message' => 'Bloc non trouvé'], 404);
        }

        $bloc->delete();

        return response()->json(['message' => 'Bloc supprimé avec succès']);
    }
}