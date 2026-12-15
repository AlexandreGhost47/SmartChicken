<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;          // l'objet qui contient tout ce que le client a envoyé
use Illuminate\Support\Facades\Hash; // pour hacher le mot de passe
use App\Models\User;                 // pour utiliser le model User

class UserController extends Controller
{
    /**
     * GET /api/users : lister tous les users avec index
     */
    public function index()
    {
        // équivalent de SELECT * FROM user
        $users = User::all();
        return response()->json($users);
    }

    /**
     * POST /api/users : créer un user avec store
     */
    public function store(Request $request)
    {
        // Vérifie les données reçues (erreur 422 automatique si une règle échoue)
        $data = $request->validate([
            'nom_user'      => 'required|string|max:128',
            'prenom_user'   => 'nullable|string|max:128',
            'email_user'    => 'required|email|max:60|unique:user,email_user',
            'phone_user'    => 'required|string|max:12|unique:user,phone_user',
            'sexe_user'     => 'nullable|in:M,F',
            'login_user'    => 'required|string|max:50|unique:user,login_user',
            'password_user' => 'required|string|min:6',
            'statut_user'   => 'nullable|in:ACTIF,SUSPENDU',
        ]);

        // On remplace le mot de passe clair par son hash
        $data['password_user'] = Hash::make($data['password_user']);

        // INSERT INTO user ... (filtré par $fillable dans le model)
        $user = User::create($data);

        return response()->json([
            'message' => 'User créé avec succès',
            'user'    => $user,
        ], 201);
    }

    /**
     * GET /api/users/{id} : afficher un seul user avec show
     */
    public function show(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User non trouvé'], 404);
        }

        return response()->json($user);
    }

    /**
     * PUT /api/users/{id} : modifier un user
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User non trouvé'], 404);
        }

        // 'sometimes' : on valide un champ seulement s'il est envoyé
        // Le 3e paramètre de unique ignore l'utilisateur actuel
        $data = $request->validate([
            'nom_user'      => 'sometimes|string|max:128',
            'prenom_user'   => 'nullable|string|max:128',
            'email_user'    => "sometimes|email|max:60|unique:user,email_user,{$id},id_user",
            'phone_user'    => "sometimes|string|max:12|unique:user,phone_user,{$id},id_user",
            'sexe_user'     => 'nullable|in:M,F',
            'login_user'    => "sometimes|string|max:50|unique:user,login_user,{$id},id_user",
            'password_user' => 'sometimes|string|min:6',
            'statut_user'   => 'sometimes|in:ACTIF,SUSPENDU',
        ]);

        // On hache le mot de passe seulement s'il a été envoyé
        if (isset($data['password_user'])) {
            $data['password_user'] = Hash::make($data['password_user']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'User modifié avec succès',
            'user'    => $user,
        ]);
    }

    /**
     * DELETE /api/users/{id} : supprimer un user
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User non trouvé'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'User supprimé avec succès']);
    }
}