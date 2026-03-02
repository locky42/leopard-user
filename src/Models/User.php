<?php

namespace Leopard\User\Models;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Contracts\Models\UserInterface;
use Leopard\User\Contracts\Models\UserRoleInterface;

#[ORM\Entity]
#[ORM\Table(name: "users")]
class User implements UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private int $id;

    #[ORM\Column(type: "string", length: 255)]
    private string $password;

    #[ORM\OneToMany(mappedBy: "user", targetEntity: UserRole::class, cascade: ["persist", "remove"])]
    private $roles;

    #[ORM\Column(type: "datetime")]
    private \DateTime $createdAt;

    #[ORM\Column(type: "datetime")]
    private \DateTime $updatedAt;

    #[ORM\Column(type: "boolean", options: ["default" => true])]
    private bool $isActive = true;

    public function __construct()
    {
        $this->roles = new ArrayCollection();
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setPassword(string $password): void
    {
        $this->password = password_hash($password, PASSWORD_BCRYPT);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRoles()
    {
        return $this->roles;
    }

    public function addRole(UserRoleInterface $role): void
    {
        $this->roles[] = $role;
    }

    public function removeRole(UserRoleInterface $role): void
    {
        $this->roles->removeElement($role);
    }

    public function hasRole(string $roleName): bool
    {
        foreach ($this->roles as $userRole) {
            if ($userRole->getRole()->getName() === $roleName) {
                return true;
            }
        }
        return false;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
            'updatedAt' => $this->updatedAt->format('Y-m-d H:i:s'),
            'isActive' => $this->isActive,
        ];
    }
}
