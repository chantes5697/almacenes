<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Producto
 * 
 * @property int $id_producto
 * @property string $nombre
 * @property string $descripcion
 * @property int $cantidad
 * @property float $precio
 * 
 * @property Stock|null $stock
 *
 * @package App\Models
 */
class Producto extends Model
{
	protected $table = 'productos';
	protected $primaryKey = 'id_producto';
	public $timestamps = false;

	protected $casts = [
		'cantidad' => 'int',
		'precio' => 'float'
	];

	protected $fillable = [
		'nombre',
		'descripcion',
		'cantidad',
		'precio'
	];

	public function stock()
	{
		return $this->hasOne(Stock::class);
	}
}
