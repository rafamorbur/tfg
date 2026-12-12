<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Muelle.
 * 
 * Representa un puerto deportivo o muelle gestionado en la plataforma.
 * Almacena información geolocalizada, datos de contacto y estado.
 * Gestiona las relaciones con los amarres que contiene, los empleados
 * asignados a él y el catálogo de servicios que ofrece.
 * 
 * @property int $id_muelle
 * @property string $nombre
 * @property string|null $descripcion
 * @property string|null $direccion
 * @property string $localidad
 * @property string $provincia
 * @property string|null $codigo_postal
 * @property float $latitud
 * @property float $longitud
 * @property string|null $telefono
 * @property string|null $email
 * @property string|null $horario
 * @property bool $activo
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class Muelle extends Model
{
    protected $table = 'muelle';
    protected $primaryKey = 'id_muelle';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'direccion',
        'localidad',
        'provincia',
        'codigo_postal',
        'latitud',
        'longitud',
        'telefono',
        'email',
        'horario',
        'activo'
    ];

    /**
     * Obtiene los amarres (puntos de atraque) que pertenecen a este muelle.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function amarres()
    {
        return $this->hasMany(Amarre::class, 'id_muelle');
    }

    /**
     * Obtiene los empleados (personal de marina) asignados a este muelle.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function empleados()
    {
        return $this->hasMany(User::class, 'id_muelle');
    }

    /**
     * Obtiene el catálogo de servicios portuarios que ofrece este muelle.
     * Incluye datos de la tabla pivote como el precio específico y su disponibilidad.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'muelle_servicio', 'id_muelle', 'id_servicio')
            ->withPivot('precio', 'disponible', 'observaciones');
    }
}