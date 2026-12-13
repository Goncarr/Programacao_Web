<?php

namespace App\Policies;

use App\Models\Reserva;
use App\Models\User;

/**
 * Regras de acesso às reservas, organizadas por operação do CRUD.
 *
 *  Operação         | Utilizador (com login)   | Gestor / Administrador
 *  -----------------|--------------------------|-----------------------
 *  ver lista        | só as suas reservas      | todas
 *  criar            | sim (para si próprio)    | sim (para qualquer utilizador)
 *  editar           | só as suas reservas      | todas
 *  apagar           | só as suas reservas      | todas
 *
 * O Laravel encontra esta classe sozinho, porque se chama <Modelo>Policy
 * e está em app/Policies. É usada nas rotas com o middleware "can:..."
 * e nas vistas com @can(...).
 */
class ReservaPolicy
{
    /** Qualquer utilizador com login pode abrir a lista (o controller filtra o que vê). */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /** Ver uma reserva: o gestor vê todas, o utilizador só as suas. */
    public function view(User $user, Reserva $reserva): bool
    {
        return $user->eGestor() || $this->eDono($user, $reserva);
    }

    /** Criar: qualquer utilizador com login. */
    public function create(User $user): bool
    {
        return true;
    }

    /** Editar: o gestor edita todas, o utilizador só as suas. */
    public function update(User $user, Reserva $reserva): bool
    {
        return $user->eGestor() || $this->eDono($user, $reserva);
    }

    /** Apagar: o gestor apaga todas, o utilizador só as suas. */
    public function delete(User $user, Reserva $reserva): bool
    {
        return $user->eGestor() || $this->eDono($user, $reserva);
    }

    /** A reserva pertence a este utilizador? ((int) evita diferenças entre "5" e 5 vindos da BD) */
    private function eDono(User $user, Reserva $reserva): bool
    {
        return (int) $reserva->user_id === (int) $user->id_utilizador;
    }
}
