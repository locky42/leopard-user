<?php

namespace Leopard\User\Contracts\Models;

use Doctrine\Common\Collections\ArrayCollection;

/**
 * Interface UserInterface
 *
 * @package Leopard\User\Contracts\Models
 */
interface UserInterface
{
    /* Get the unique identifier of the user.
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Set the password of the user.
     *
     * @param string $password
     */
    public function setPassword(string $password): void;

    /**
     * Verify the password of the user.
     *
     * @param string $password
     * @return bool
     */
    public function verifyPassword(string $password): bool;

    /* Get the password hash of the user.
     *
     * @return string
     */
    public function getPassword(): string;

    /**
     * Get the roles of the user.
     *
     * @return ArrayCollection
     */
    public function getRoles(): ArrayCollection;

    /**
     * Add a role to the user.
     *
     * @param RoleInterface $role
     */
    public function addRole(RoleInterface $role): void;

    /**
     * Remove a role from the user.
     *
     * @param RoleInterface $role
     */
    public function removeRole(RoleInterface $role): void;

    /**
     * Check if the user has a specific role by name.
     *
     * @param string $roleName
     * @return bool
     */
    public function hasRole(string $roleName): bool;

    /**
     * Get the creation date of the user.
     *
     * @return \DateTime
     */
    public function getCreatedAt(): \DateTime;

    /**
     * Set the creation date of the user.
     *
     * @param \DateTime $createdAt
     */
    public function setCreatedAt(\DateTime $createdAt): void;

    /**
     * Get the last update date of the user.
     *
     * @return \DateTime
     */
    public function getUpdatedAt(): \DateTime;

    /**
     * Set the last update date of the user.
     *
     * @param \DateTime $updatedAt
     */
    public function setUpdatedAt(\DateTime $updatedAt): void;

    /**
     * Check if the user is active.
     *
     * @return bool
     */
    public function isActive(): bool;

    /**
     * Set the active status of the user.
     *
     * @param bool $isActive
     */
    public function setIsActive(bool $isActive): void;

    /**
     * Convert the user to an array.
     *
     * @return array
     */
    public function toArray(): array;
}
