<?php

namespace App\Models;    // addresse du ficher

use Illuminate\Database\Eloquent\Model;  // importe la classe mere d'eloquent

class User extends Model
{
    protected  $table = 'user';  // sinon laravel chercherait users donc je precise car laravel cherche le puriel
    protected $primaryKey = 'id_user'; // pour que laravel ne cherche pas id mais plutot id_user
    public $incrementing = true;  //
    public $timestamps = true;
    //liste des colonnes autorises a etre remplies en masse via ceated()
    protected $fillable = [
        'nom_user',
        'prenom_user',
        'email_user',
        'password_user',
        'phone_user',
        'sexe_user',
        'login_user',
        'statut_user',
    ];

   //un user pet avoir plusieurs roles et un role peut appartenir a plusieurs userss

    public function roles()
{
    return $this->belongsToMany(
        Role::class,
        'user_role',   // table pivot
        'id_user',     // clé de User dans le pivot
        'id_role'      // clé de Role dans le pivot
    )->withTimestamps();
}

    protected $hidden = ['password_user'];  // la colonne est retiree automatiquement lorsque le model est conevrti en json
}
