<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Bloc
 * 
 * @property int $id_bloc
 * @property string $label_bloc
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Vaccin[] $vaccins
 * @property Collection|Produit[] $produits
 *
 * @package App\Models
 */
class Bloc extends Model
{
	protected $table = 'bloc';
	protected $primaryKey = 'id_bloc';

	protected $fillable = [
		'label_bloc'
	];

	public function vaccins()
	{
		return $this->belongsToMany(Vaccin::class, 'bloc_vaccin', 'id_bloc', 'id_vaccin')
					->withTimestamps();
	}

	public function produits()
	{
		return $this->hasMany(Produit::class, 'id_bloc');
	}
}
