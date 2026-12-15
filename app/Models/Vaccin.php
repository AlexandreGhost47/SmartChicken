<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Vaccin
 * 
 * @property int $id_vaccin
 * @property string $label_vaccin
 * @property int $prix_vaccin
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Bloc[] $blocs
 *
 * @package App\Models
 */
class Vaccin extends Model
{
	protected $table = 'vaccin';
	protected $primaryKey = 'id_vaccin';

	protected $casts = [
		'prix_vaccin' => 'int'
	];

	protected $fillable = [
		'label_vaccin',
		'prix_vaccin'
	];

	public function blocs()
	{
		return $this->belongsToMany(Bloc::class, 'bloc_vaccin', 'id_vaccin', 'id_bloc')
					->withTimestamps();
	}
}
