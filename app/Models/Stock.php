<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Stock
 * 
 * @property int $almacen_id
 * @property int $producto_id
 * 
 * @property Almacene $almacene
 * @property Producto $producto
 *
 * @package App\Models
 */
class Stock extends Model
{
	protected $table = 'stock';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'almacen_id' => 'int',
		'producto_id' => 'int'
	];

	protected $fillable = [
		'almacen_id',
		'producto_id'
	];

	public function almacene()
	{
		return $this->belongsTo(Almacene::class, 'almacen_id');
	}

	public function producto()
	{
		return $this->belongsTo(Producto::class);
	}
}
