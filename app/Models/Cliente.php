<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'apellido',
        'cedula',
        'telefono',
        'email',
        'direccion',
        'ciudad',
    ];

    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class);
    }
}
