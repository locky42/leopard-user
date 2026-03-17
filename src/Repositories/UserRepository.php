<?php

namespace Leopard\User\Repositories;

use Leopard\Doctrine\Repositories\RepositoryAbstract;
use Leopard\User\Contracts\Models\UserInterface;
use Leopard\User\Contracts\Repositories\UserRepositoryInterface;

class UserRepository extends RepositoryAbstract implements UserRepositoryInterface
{
    /**
     * Find user by ID
     *
     * @param int $id User ID
     * @return UserInterface|null Returns user or null if not found
     */
    public function findById(int $id): ?UserInterface
    {
        return $this->entityManager->find(UserInterface::class, $id);
    }

    /**
     * Save user to the database
     *
     * @param UserInterface $user User to save
     * @return bool True on success, false on failure
     */
    public function save(UserInterface $user): bool
    {
        $user->setUpdatedAt(new \DateTime());
        $this->entityManager->persist($user);
        try {
            $this->entityManager->flush();
        } catch (\Exception $e) {
            throw $e;
            return false;
        }
        
        return true;
    }
}
