<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use hasFactory;

    protected $table = 'reservas';
    protected $primaryKey = 'id_reserva';
    protected $fillable = ['id_emprestimo','id_utilizador', 'data_inicio','data_fim','aprovado'];

    public function emprestimo()
    {
        return $this->belongsTo(Emprestimo::class, 'id_emprestimo');
    }

    public function equipamentos()
    {
        return $this->belongsToMany(Equipamento::class, 'reserva_tem_equipamento', 'id_reserva', 'id_equipamento');
    }
}
