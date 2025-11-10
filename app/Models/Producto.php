<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Producto
 *
 * @property $id
 * @property $nombre_producto
 * @property $descripcion_producto
 * @property $precio_compra
 * @property $preciounitario
 * @property $fecha_ingreso
 * @property $cantidad_ingresada
 * @property $stock
 * @property $estado
 * @property $modelo_id
 * @property $marca_id
 * @property $categoria_id
 * @property $unidadmedida_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Categorium $categorium
 * @property Marca $marca
 * @property Modelo $modelo
 * @property Unidadmedida $unidadmedida
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Producto extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre_producto', 'descripcion_producto', 'precio_compra', 'preciounitario', 'fecha_ingreso', 'cantidad_ingresada', 'stock', 'estado', 'modelo_id', 'marca_id', 'categoria_id', 'unidadmedida_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categorium()
    {
        return $this->belongsTo(\App\Models\Categorium::class, 'categoria_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function marca()
    {
        return $this->belongsTo(\App\Models\Marca::class, 'marca_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function modelo()
    {
        return $this->belongsTo(\App\Models\Modelo::class, 'modelo_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function unidadmedida()
    {
        return $this->belongsTo(\App\Models\Unidadmedida::class, 'unidadmedida_id', 'id');
    }
    
}
