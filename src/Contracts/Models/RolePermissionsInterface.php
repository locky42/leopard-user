<?php

namespace Leopard\User\Contracts\Models;

interface RolePermissionsInterface
{
    public function getId(): int;

    public function getRole(): RoleInterface;

    public function setRole(RoleInterface $role): void;

    public function getPermission(): PermissionInterface;

    public function setPermission(PermissionInterface $permission): void;

    public function toArray(): array;
}
