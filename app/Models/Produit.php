<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Produit
 * 
 * @property int $id_produits
 * @property string $label_produits
 * @property string $description_produits
 * @property string $type_produits
 * @property int $quantite_produits
 * @property float $prix_produits
 * @property int $id_user
 * @property int $id_bloc
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Bloc $bloc
 * @property User $user
 *
 * @package App\Models
 */
class Produit extends Model
{
	protected $table = 'produits';
	protected $primaryKey = 'id_produits';

	protected $casts = [
		'quantite_produits' => 'int',
		'prix_produits' => 'float',
		'id_user' => 'int',
		'id_bloc' => 'int'
	];

	protected $fillable = [
		'label_produits',
		'description_produits',
		'type_produits',
		'quantite_produits',
		'prix_produits',
		'id_user',
		'id_bloc'
	];

	public function bloc()
	{
		return $this->belongsTo(Bloc::class, 'id_bloc');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
