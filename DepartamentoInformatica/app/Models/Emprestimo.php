<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    protected $table = 'emprestimos';
    protected $primaryKey = 'id_emprestimo';
    protected $fillable = ['data_devolucao', 'data_levantamento'];

    function reserva()
    {
        return $this->hasOne(Reserva::class,'id_emprestimo');
    }
}
