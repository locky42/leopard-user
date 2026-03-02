<?php

namespace Leopard\User\Contracts\Models;

interface RoleInterface
{
    public function getId(): int;

    public function getName(): string;

    public function setName(string $name): void;

    public function getCreatedAt(): \DateTime;

    public function setCreatedAt(\DateTime $createdAt): void;

    public function getUpdatedAt(): \DateTime;

    public function setUpdatedAt(\DateTime $updatedAt): void;

    public function getPermissions(): array;

    public function addPermission(RolePermissionsInterface $permission): void;

    public function removePermission(RolePermissionsInterface $permission): void;

    public function hasPermission(string $permissionName): bool;

    public function toArray(): array;
}
