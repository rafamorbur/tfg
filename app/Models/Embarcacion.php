<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Embarcacion.
 * 
 * Representa una embarcación (barco, velero, yate, etc.) registrada en el sistema.
 * Almacena sus datos identificativos, matrícula, características físicas 
 * (dimensiones, capacidad) y datos del seguro. 
 * Gestiona las relaciones con sus propietarios/gestores y sus reservas.
 * 
 * @property int $id_embarcacion
 * @property string $nombre
 * @property string $matricula
 * @property string|null $tipo
 * @property float $eslora
 * @property float $manga
 * @property float $calado
 * @property string|null $bandera
 * @property string|null $numero_poliza_seguro
 * @property string|null $vencimiento_seguro
 * @property string|null $mmsi
 * @property int|null $capacidad
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class Embarcacion extends Model
{
    protected $table = 'embarcacion';
    protected $primaryKey = 'id_embarcacion';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'matricula',
        'tipo',
        'eslora',
        'manga',
        'calado',
        'bandera',
        'numero_poliza_seguro',
        'vencimiento_seguro',
        'mmsi',
        'capacidad'
    ];

    /**
     * Obtiene los usuarios propietarios o gestores de esta embarcación.
     * Incluye datos de la tabla pivote como el rol y la fecha de asociación.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'usuario_embarcacion', 'id_embarcacion', 'id_usuario')
            ->withPivot('rol', 'fecha_asociacion');
    }

    /**
     * Obtiene las reservas asociadas a esta embarcación.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'id_embarcacion');
    }
}