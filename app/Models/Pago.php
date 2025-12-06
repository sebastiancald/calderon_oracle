<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $table = 'pagos';
    
    protected $fillable = [
        'cedula',
        'pago_mensual',
        'fecha_pago',
        'direccion_ip',
    ];

    protected function casts(): array
    {
        return [
            'fecha_pago' => 'date',
            'pago_mensual' => 'decimal:2',
        ];
    }

    /**
     * Relación con el cliente
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cedula', 'cedula');
    }
}
