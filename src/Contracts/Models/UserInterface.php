<?php

namespace Leopard\User\Contracts\Models;

interface UserInterface
{
    public function getId(): int;

    public function setPassword(string $password): void;

    public function verifyPassword(string $password): bool;

    public function getPassword(): string;

    public function getRoles();

    public function addRole(UserRoleInterface $role): void;

    public function removeRole(UserRoleInterface $role): void;

    public function hasRole(string $roleName): bool;

    public function getCreatedAt(): \DateTime;

    public function setCreatedAt(\DateTime $createdAt): void;

    public function getUpdatedAt(): \DateTime;

    public function setUpdatedAt(\DateTime $updatedAt): void;

    public function isActive(): bool;

    public function setIsActive(bool $isActive): void;

    public function toArray(): array;
}
