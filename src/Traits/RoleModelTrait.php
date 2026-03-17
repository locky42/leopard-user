<?php

namespace Leopard\User\Traits;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Leopard\User\Contracts\Models\UserInterface;
use Leopard\User\Contracts\Models\PermissionInterface;

/**
 * Trait RoleModelTrait
 *
 * This trait provides common properties and methods for role models.
 */
trait RoleModelTrait
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    protected int $id;

    #[ORM\Column(type: "string", length: 255, unique: true)]
    protected string $name;

    #[ORM\ManyToMany(targetEntity: PermissionInterface::class, inversedBy: "roles")]
    #[ORM\JoinTable(name: "role_permissions")]
    #[ORM\JoinColumn(name: "role_id", referencedColumnName: "id", onDelete: "CASCADE")]
    #[ORM\InverseJoinColumn(name: "permission_id", referencedColumnName: "id", onDelete: "CASCADE")]
    protected $permissions;

    #[ORM\ManyToMany(targetEntity: UserInterface::class, mappedBy: "roles")]
    protected $users;

    #[ORM\Column(type: "datetime")]
    protected \DateTime $createdAt;

    #[ORM\Column(type: "datetime")]
    protected \DateTime $updatedAt;

    /**
     * RoleModelTrait constructor.
     */
    public function __construct()
    {
        $this->permissions = new ArrayCollection();
        $this->users = new ArrayCollection();
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    /* Get the unique identifier of the role.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Get the name of the role.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Set the name of the role.
     *
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Get the creation date of the role.
     *
     * @return \DateTime
     */
    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    /**
     * Set the creation date of the role.
     *
     * @param \DateTime $createdAt
     */
    public function setCreatedAt(\DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * Get the last update date of the role.
     *
     * @return \DateTime
     */
    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    /**
     * Set the last update date of the role.
     *
     * @param \DateTime $updatedAt
     */
    public function setUpdatedAt(\DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    /**
     * Get the permissions associated with the role.
     *
     * @return Collection
     */
    public function getPermissions(): Collection
    {
        return $this->permissions;
    }

    /**
     * Add a permission to the role.
     *
     * @param PermissionInterface $permission
     */
    public function addPermission(PermissionInterface $permission): void
    {
        if (!$this->permissions->contains($permission)) {
            $this->permissions[] = $permission;
            if ($permission instanceof PermissionInterface) {
                $permission->addRole($this);
            }
        }
    }

    /**
     * Remove a permission from the role.
     *
     * @param PermissionInterface $permission
     */
    public function removePermission(PermissionInterface $permission): void
    {
        if ($this->permissions->contains($permission)) {
            $this->permissions->removeElement($permission);
            if ($permission instanceof PermissionInterface) {
                $permission->removeRole($this);
            }
        }
    }

    /**
     * Check if the role has a specific permission by name.
     *
     * @param string $permissionName
     * @return bool
     */
    public function hasPermission(string $permissionName): bool
    {
        foreach ($this->permissions as $permission) {
            if ($permission->getName() === $permissionName) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get the users associated with the role.
     *
     * @return Collection
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    /**
     * Add a user to the role.
     *
     * @param UserInterface $user
     */
    public function addUser(UserInterface $user): void
    {
        if (!$this->users->contains($user)) {
            $this->users[] = $user;
            $user->addRole($this);
        }
    }

    /**
     * Remove a user from the role.
     *
     * @param UserInterface $user
     */
    public function removeUser(UserInterface $user): void
    {
        if ($this->users->contains($user)) {
            $this->users->removeElement($user);
            $user->removeRole($this);
        }
    }

    /**
     * Check if the role has a specific user.
     *
     * @param UserInterface $user
     * @return bool
     */
    public function hasUser(UserInterface $user): bool
    {
        return $this->users->contains($user);
    }

    /**
     * Convert the role to an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
            'updatedAt' => $this->updatedAt->format('Y-m-d H:i:s'),
            'permissions' => array_map(function (PermissionInterface $permission) {
                return $permission->toArray();
            }, $this->permissions->toArray()),
            'users' => array_map(function (UserInterface $user) {
                return $user->toArray();
            }, $this->users->toArray()),
        ];
    }
}
