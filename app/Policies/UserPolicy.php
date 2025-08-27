<?php

namespace App\Policies;

use App\Models\User;

/**
 * Policy для управления действиями пользователей.
 *
 * @package App\Policies
 */
class UserPolicy
{
    /**
     * Определяет, может ли юзер просматривать список всех юзеров.
     *
     * @param  User  $authUser
     * @return bool
     */
    public function viewAny(User $authUser): bool
    {
        return in_array($authUser->role, ['admin', 'manager']);
    }

    /**
     * Определяет, может ли юзер просматривать конкретного юзера.
     *
     * @param  User  $authUser
     * @param  User  $user
     * @return bool
     */
    public function view(User $authUser, User $user): bool
    {
        return in_array($authUser->role, ['admin', 'manager']) || $authUser->id === $user->id;
    }

    /**
     * Определяет, может ли юзер создавать нового юзера.
     *
     * @param  User  $authUser
     * @return bool
     */
    public function create(User $authUser): bool
    {
        return $authUser->role === 'admin';
    }

    /**
     * Может ли юзер обновлять данные другого юзера.
     *
     * @param  User  $authUser
     * @param  User  $user
     * @return bool
     */
    public function update(User $authUser, User $user): bool
    {
        return $authUser->role === 'admin' || $authUser->id === $user->id;
    }

    /**
     * Определяет, может ли юзер удалить другого юзер.
     *
     * @param  User  $authUser
     * @param  User  $user
     * @return bool
     */
    public function delete(User $authUser, User $user): bool
    {
        return $authUser->role === 'admin';
    }

    /**
     * Может ли юзер восстановить удаленного юзера.
     *
     * @param  User  $authUser
     * @param  User  $user
     * @return bool
     */
    public function restore(User $authUser, User $user): bool
    {
        return $authUser->role === 'admin';
    }
}
