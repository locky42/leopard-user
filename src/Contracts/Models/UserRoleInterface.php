<?php

namespace Leopard\User\Contracts\Models;

interface UserRoleInterface
{
    public function getId(): int;

    public function getUser(): UserInterface;

    public function setUser(UserInterface $user): void;

    public function getRole(): RoleInterface;

    public function setRole(RoleInterface $role): void;

    public function toArray(): array;
}
