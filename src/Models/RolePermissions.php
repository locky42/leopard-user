<?php

namespace Leopard\User\Models;

use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Contracts\Models\RolePermissionsInterface;
use Leopard\User\Contracts\Models\RoleInterface;
use Leopard\User\Contracts\Models\PermissionInterface;

#[ORM\Entity]
#[ORM\Table(name: "role_permissions")]
class RolePermissions implements RolePermissionsInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private int $id;

    #[ORM\ManyToOne(targetEntity: Role::class)]
    #[ORM\JoinColumn(name: "role_id", referencedColumnName: "id", onDelete: "CASCADE")]
    private Role $role;

    #[ORM\ManyToOne(targetEntity: Permission::class)]
    #[ORM\JoinColumn(name: "permission_id", referencedColumnName: "id", onDelete: "CASCADE")]
    private Permission $permission;

    public function getId(): int
    {
        return $this->id;
    }

    public function getRole(): RoleInterface
    {
        return $this->role;
    }

    public function setRole(RoleInterface $role): void
    {
        $this->role = $role;
    }

    public function getPermission(): PermissionInterface
    {
        return $this->permission;
    }

    public function setPermission(PermissionInterface $permission): void
    {
        $this->permission = $permission;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'role' => $this->role->getName(),
            'permission' => $this->permission->getName(),
        ];
    }
}
