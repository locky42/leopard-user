<?php

namespace Leopard\User\Contracts\Repositories;

use Leopard\User\Contracts\Models\UserInterface;

interface UserRepositoryInterface
{
    /**
     * Find user by ID
     *
     * @param int $id User ID
     * @return UserInterface|null Returns user or null if not found
     */
    public function findById(int $id): ?UserInterface;

    /**
     * Save user to the database
     *
     * @param UserInterface $user User to save
     * @return bool True on success, false on failure
     */
    public function save(UserInterface $user): bool;
}
