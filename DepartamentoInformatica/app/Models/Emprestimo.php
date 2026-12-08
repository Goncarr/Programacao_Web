<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Emprestimo extends Model
{
    protected $table = 'emprestimos';
    protected $primaryKey = 'id_emprestimo';
    protected $fillable = ['data_devolucao', 'data_levantamento'];
    use HasFactory;

    function reserva()
    {
        return $this->hasOne(Reserva::class,'id_emprestimo');
    }
}
