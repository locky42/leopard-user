<?php

namespace Leopard\User\Contracts\Models;

use Doctrine\Common\Collections\Collection;

/**
 * Interface PermissionInterface
 * @package Leopard\User\Contracts\Models
 */
interface PermissionInterface
{
    /* Get the unique identifier of the permission.
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the name of the permission.
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Set the name of the permission.
     *
     * @param string $name
     */
    public function setName(string $name): void;

    /**
     * Get the description of the permission.
     *
     * @return string|null
     */
    public function getDescription(): ?string;

    /**
     * Set the description of the permission.
     *
     * @param string|null $description
     */
    public function setDescription(?string $description): void;

    /**
     * Get the creation date of the permission.
     *
     * @return \DateTime
     */
    public function getCreatedAt(): \DateTime;

    /**
     * Set the creation date of the permission.
     *
     * @param \DateTime $createdAt
     */
    public function setCreatedAt(\DateTime $createdAt): void;

    /**
     * Get the last update date of the permission.
     *
     * @return \DateTime
     */
    public function getUpdatedAt(): \DateTime;

    /**
     * Set the last update date of the permission.
     *
     * @param \DateTime $updatedAt
     */
    public function setUpdatedAt(\DateTime $updatedAt): void;

    /**
     * Convert the permission to an array.
     *
     * @return array
     */
    public function toArray(): array;

    /**
     * Get the roles that have this permission.
     *
     * @return Collection
     */
    public function getRoles(): Collection;

    /**
     * Add a role to this permission.
     *
     * @param RoleInterface $role
     */
    public function addRole(RoleInterface $role): void;

    /**
     * Remove a role from this permission.
     *
     * @param RoleInterface $role
     */
    public function removeRole(RoleInterface $role): void;
}
