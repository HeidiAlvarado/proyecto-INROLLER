<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persiana extends Model
{
    protected $fillable = [
        'nombre',
        'tipo',
        'descripcion',
        'precio_m2',
        'imagen_principal',
        'galeria',
    ];

    protected $casts = [
        'galeria' => 'array',
        'colores' => 'array',  
        'colores' => 'array', 
    ];
}
