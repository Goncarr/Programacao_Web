<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'reservas';
    protected $primaryKey = 'id_reserva';
    protected $fillable = ['id_emprestimo', 'user_id', 'data_inicio', 'data_fim', 'aprovado'];

    // Valor por defeito: uma reserva nova começa sempre pendente
    protected $attributes = [
        'aprovado' => false,
    ];

    protected $casts = [
        'data_inicio' => 'date:Y-m-d',
        'data_fim' => 'date:Y-m-d',
        'aprovado' => 'boolean',
    ];

    public function utilizador()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_utilizador');
    }

    public function emprestimo()
    {
        return $this->belongsTo(Emprestimo::class, 'id_emprestimo', 'id_emprestimo');
    }

    public function equipamentos()
    {
        return $this->belongsToMany(Equipamento::class, 'reserva_tem_equipamento', 'id_reserva', 'id_equipamento')
            ->withTimestamps();
    }
}
