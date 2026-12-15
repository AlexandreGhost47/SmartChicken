<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // la table s'appelle 'role' (et non 'roles')
    protected $table = 'role';

    // la clé primaire s'appelle 'id_role' (et non 'id')
    protected $primaryKey = 'id_role';

    // Colonnes remplissables via create() / update()
    protected $fillable = [
        'label_role',
    ];

    // Un rôle peut être attribué à plusieurs users (via la table user_role)
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_role',   // table pivot
            'id_role',     // clé de Role dans le pivot
            'id_user'      // clé de User dans le pivot
        )->withTimestamps(); // le pivot a created_at / updated_at
    }

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'role_permission',   // table pivot
            'id_role',           // clé de Role dans le pivot
            'id_permissions'     // clé de Permission dans le pivot
        )->withTimestamps();
    }
}