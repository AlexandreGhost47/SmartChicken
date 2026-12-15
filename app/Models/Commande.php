<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Commande
 * 
 * @property int $id_commande
 * @property Carbon $date_commande
 * @property int $total_commande
 * @property string $statut_commande
 * @property int $id_user
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class Commande extends Model
{
	protected $table = 'commande';
	protected $primaryKey = 'id_commande';

	protected $casts = [
		'date_commande' => 'datetime',
		'total_commande' => 'int',
		'id_user' => 'int'
	];

	protected $fillable = [
		'date_commande',
		'total_commande',
		'statut_commande',
		'id_user'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
