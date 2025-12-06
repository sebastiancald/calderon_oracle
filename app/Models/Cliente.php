<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';
    
    protected $primaryKey = 'cedula';
    
    public $incrementing = false;
    
    protected $keyType = 'string';
    
    protected $fillable = [
        'cedula',
        'correo',
        'nombres',
        'direccion',
        'telefono',
    ];

    /**
     * Relación con los pagos del cliente
     */
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'cedula', 'cedula');
    }
}

