<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    use HasFactory;

    public const ESTADOS = ['Bom', 'Razoavél', 'Usado'];

    protected $table = 'equipamentos';
    protected $primaryKey = 'id_equipamento';
    protected $fillable = ['codigo','nome','descricao','estado','localizacao','id_categoria'];

    function categoria()
    {
        return $this->belongsTo(Categoria::class,'id_categoria');
    }

    public function indisponibilidades()
    {
        return $this->hasMany(Indisponibilidade::class, 'id_equipamento');
    }

    public function reservas()
    {
        return $this->belongsToMany(Reserva::class, 'reserva_tem_equipamento', 'id_equipamento', 'id_reserva')
            ->withTimestamps();
    }
}
