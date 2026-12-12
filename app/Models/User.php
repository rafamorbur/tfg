<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Modelo User (Usuario).
 * 
 * Representa a los usuarios de la plataforma (clientes, empleados y administradores).
 * Gestiona la autenticación y las relaciones con roles, muelles, 
 * embarcaciones (a través de la tabla pivote) y reservas.
 * 
 * @property int $id_usuario
 * @property string $nombre
 * @property string $apellidos
 * @property string $email
 * @property string $password
 * @property string|null $telefono
 * @property string $documento_tipo
 * @property string $numero_documento
 * @property string|null $direccion
 * @property bool $activo
 * @property int $id_rol
 * @property int|null $id_muelle
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // --- LÍNEAS AÑADIDAS PARA CONECTAR CON TU TABLA ---
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    // --------------------------------------------------

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'apellidos',
        'email',
        'password',
        'telefono',
        'documento_tipo',
        'numero_documento',
        'direccion',
        'activo',
        'id_rol',
        'id_muelle'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- RELACIONES ---

    /**
     * Obtiene el rol asociado al usuario.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    /**
     * Obtiene el muelle asignado al usuario (en caso de ser empleado).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function muelle()
    {
        return $this->belongsTo(Muelle::class, 'id_muelle');
    }

    /**
     * Obtiene las embarcaciones asociadas al usuario.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function embarcaciones()
    {
        return $this->belongsToMany(Embarcacion::class, 'usuario_embarcacion', 'id_usuario', 'id_embarcacion')
            ->withPivot('rol', 'fecha_asociacion');
    }

    /**
     * Obtiene las reservas realizadas por el usuario.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'id_usuario');
    }
}