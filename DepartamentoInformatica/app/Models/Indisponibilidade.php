<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indisponibilidade extends Model
{
    use HasFactory;

    protected $table = 'indisponibilidades';
    protected $primaryKey = 'id_indisponibilidade';
    protected $fillable = ['data_inicio','data_fim','motivo','id_equipamento'];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim'    => 'date',
    ];

    function equipamento()
    {
        return $this->belongsTo(Equipamento::class, 'id_equipamento');
    }
}
