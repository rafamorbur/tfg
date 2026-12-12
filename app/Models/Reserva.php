<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Reserva.
 * 
 * Representa una reserva de amarre realizada por un cliente.
 * Almacena el código único, las fechas de estancia, el estado actual
 * y el precio total congelado. Gestiona las relaciones con el usuario, 
 * la embarcación, el amarre y los servicios extra contratados.
 * 
 * @property int $id_reserva
 * @property string $codigo_reserva
 * @property int $id_usuario
 * @property int $id_embarcacion
 * @property int $id_amarre
 * @property string $fecha_entrada
 * @property string $fecha_salida
 * @property string $estado
 * @property float $precio_total
 * @property string|null $observaciones
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class Reserva extends Model
{
    protected $table = 'reserva';
    protected $primaryKey = 'id_reserva';

    protected $fillable = [
        'codigo_reserva',
        'id_usuario',
        'id_embarcacion',
        'id_amarre',
        'fecha_entrada',
        'fecha_salida',
        'estado',
        'precio_total',
        'observaciones'
    ];

    /**
     * Obtiene el usuario (cliente) que realizó la reserva.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    /**
     * Obtiene la embarcación asociada a la reserva.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function embarcacion()
    {
        return $this->belongsTo(Embarcacion::class, 'id_embarcacion');
    }

    /**
     * Obtiene el amarre que se ha reservado.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function amarre()
    {
        return $this->belongsTo(Amarre::class, 'id_amarre');
    }

    /**
     * Obtiene los servicios adicionales contratados en esta reserva.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'reserva_servicio', 'id_reserva', 'id_servicio')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }
}