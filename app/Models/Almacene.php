<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Almacene
 * 
 * @property int $id_almacen
 * @property string $nombre
 * 
 * @property Stock|null $stock
 *
 * @package App\Models
 */
class Almacene extends Model
{
	protected $table = 'almacenes';
	protected $primaryKey = 'id_almacen';
	public $timestamps = false;

	protected $fillable = [
		'nombre'
	];

	public function stock()
	{
		return $this->hasOne(Stock::class, 'almacen_id');
	}
}
