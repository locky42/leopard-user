<?php

namespace Leopard\User\Contracts\Models;

use Doctrine\Common\Collections\ArrayCollection;

/**
 * Interface RoleInterface
 * @package Leopard\User\Contracts\Models
 */
interface RoleInterface
{
    /**
     * Get the unique identifier of the role.
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the name of the role.
     *
     * @return string
     */
    public function getName(): string;

    /**
    * Set the name of the role.
    *
    * @param string $name
    */
    public function setName(string $name): void;

    /**
     * Get the creation date of the role.
     *
     * @return \DateTime
     */
    public function getCreatedAt(): \DateTime;

    /**
    * Set the creation date of the role.
    *
    * @param \DateTime $createdAt
    */
    public function setCreatedAt(\DateTime $createdAt): void;

    /**
    * Get the last update date of the role.
    *
    * @return \DateTime
    */
    public function getUpdatedAt(): \DateTime;

    /**
     * Set the last update date of the role.
     *
     * @param \DateTime $updatedAt
     */
    public function setUpdatedAt(\DateTime $updatedAt): void;

    /**
    * Get the users that have this role.
    *
    * @return ArrayCollection
    */
    public function getUsers(): ArrayCollection;

    /**
    * Get the permissions that belong to this role.
    *
    * @return ArrayCollection
    */
    public function getPermissions(): ArrayCollection;

    /**
     * Add a permission to this role.
     *
     * @param PermissionInterface $permission
     */
    public function addPermission(PermissionInterface $permission): void;

    /**
     * Remove a permission from this role.
     *
     * @param PermissionInterface $permission
     */
    public function removePermission(PermissionInterface $permission): void;

    /**
     * Check if the role has a specific permission by name.
     *
     * @param string $permissionName
     * @return bool
     */
    public function hasPermission(string $permissionName): bool;

    /**
     * Convert the role to an array.
     *
     * @return array
     */
    public function toArray(): array;
}
