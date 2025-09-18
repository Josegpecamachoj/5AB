<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';
    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'ubicacion'
    ];
     public function asistentes()
    {
        return $this->hasMany(Asistentes::class);
    }
         public function ponentes()
    {
        return $this->hasMany(Ponentes::class);
    }
}