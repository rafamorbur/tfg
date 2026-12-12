<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Amarre.
 * 
 * Representa los puntos de atraque (amarres) dentro de un muelle.
 * Almacena las dimensiones máximas permitidas (eslora, manga, calado), 
 * la tarifa base diaria, su estado operativo y su disponibilidad.
 * 
 * @property int $id_amarre
 * @property int $id_muelle
 * @property string $numero
 * @property float $eslora_max
 * @property float $manga_max
 * @property float $calado_max
 * @property string $estado
 * @property float $tarifa_base
 * @property string|null $observaciones
 * @property bool $activo
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class Amarre extends Model
{
    protected $table = 'amarre';
    protected $primaryKey = 'id_amarre';
    public $timestamps = false;

    protected $fillable = [
        'id_muelle',
        'numero',
        'eslora_max',
        'manga_max',
        'calado_max',
        'estado',
        'tarifa_base',
        'observaciones',
        'activo'
    ];

    /**
     * Obtiene el muelle al que pertenece el amarre.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function muelle()
    {
        return $this->belongsTo(Muelle::class, 'id_muelle');
    }

    /**
     * Obtiene las reservas asociadas a este amarre.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'id_amarre');
    }
}