<?php

namespace Leopard\User\Contracts\Models;

interface PermissionInterface
{
    public function getId(): int;

    public function getName(): string;

    public function setName(string $name): void;

    public function getCreatedAt(): \DateTime;

    public function setCreatedAt(\DateTime $createdAt): void;

    public function getUpdatedAt(): \DateTime;

    public function setUpdatedAt(\DateTime $updatedAt): void;

    public function toArray(): array;
}
