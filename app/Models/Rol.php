<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Rol.
 * 
 * Representa los roles de acceso disponibles en el sistema 
 * (Cliente, Empleado y Administrador). Define los permisos
 * y el nivel de acceso de cada usuario en la plataforma.
 * 
 * @property int $id_rol
 * @property string $nombre
 * @property string|null $descripcion
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class Rol extends Model
{
    protected $table = 'rol';
    protected $primaryKey = 'id_rol';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion'];

    /**
     * Obtiene los usuarios que tienen asignado este rol.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function usuarios()
    {
        return $this->hasMany(User::class, 'id_rol');
    }
}