<?php

namespace App\Policies;

use App\Models\Pedido;
use App\Models\User;

class PedidoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['Administrador', 'Mozo', 'Cajero', 'Cocina']);
    }

    public function view(User $user, Pedido $pedido): bool
    {
        return $user->hasRole(['Administrador', 'Mozo', 'Cajero', 'Cocina']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['Administrador', 'Mozo']);
    }

    public function update(User $user, Pedido $pedido): bool
    {
        return $user->hasRole(['Administrador', 'Mozo', 'Cocina']);
    }

    public function cancel(User $user, Pedido $pedido): bool
    {
        return $user->hasRole(['Administrador', 'Mozo']);
    }
}
