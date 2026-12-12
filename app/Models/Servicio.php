<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Servicio.
 * 
 * Representa un servicio portuario extra que puede ser contratado 
 * durante una reserva (ej. agua potable, electricidad, limpieza, marinería).
 * Almacena su categoría, precio base y la unidad de cobro (por día, por consumo, etc.).
 * 
 * @property int $id_servicio
 * @property string $nombre
 * @property string|null $descripcion
 * @property string $categoria
 * @property float $precio_base
 * @property string $unidad_cobro
 * @property bool $activo
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class Servicio extends Model
{
    protected $table = 'servicio';
    protected $primaryKey = 'id_servicio';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria',
        'precio_base',
        'unidad_cobro',
        'activo'
    ];

    /**
     * Obtiene los muelles que ofrecen este servicio.
     * Incluye datos de la tabla pivote como el precio específico en ese muelle
     * y su disponibilidad.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function muelles()
    {
        return $this->belongsToMany(Muelle::class, 'muelle_servicio', 'id_servicio', 'id_muelle')
            ->withPivot('precio', 'disponible');
    }
}