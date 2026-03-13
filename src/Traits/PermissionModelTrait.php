<?php

namespace Leopard\User\Traits;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Contracts\Models\RoleInterface;

/**
 * Trait PermissionModelTrait
 *
 * This trait provides common properties and methods for permission models.
 */
trait PermissionModelTrait
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    protected int $id;

    #[ORM\Column(type: "string", length: 255, unique: true)]
    protected string $name;

    #[ORM\ManyToMany(targetEntity: RoleInterface::class, mappedBy: "permissions")]
    protected $roles;

    #[ORM\Column(type: "datetime")]
    protected \DateTime $createdAt;

    #[ORM\Column(type: "datetime")]
    protected \DateTime $updatedAt;

    /**
     * PermissionModelTrait constructor.
     */
    public function __construct()
    {
        $this->roles = new ArrayCollection();
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    /**
     * Get the roles associated with the permission.
     *
     * @return ArrayCollection
     */
    public function getRoles(): ArrayCollection
    {
        return $this->roles;
    }

    /**
     * Add a role to the permission.
     *
     * @param RoleInterface $role
     */
    public function addRole(RoleInterface $role): void
    {
        if (!$this->roles->contains($role)) {
            $this->roles[] = $role;
            $role->addPermission($this);
        }
    }

    /**
     * Remove a role from the permission.
     *
     * @param RoleInterface $role
     */
    public function removeRole(RoleInterface $role): void
    {
        if ($this->roles->contains($role)) {
            $this->roles->removeElement($role);
            $role->removePermission($this);
        }
    }

    /**
     * Get the ID of the permission.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Get the name of the permission.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Set the name of the permission.
     *
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Get the creation date of the permission.
     *
     * @return \DateTime
     */
    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    /**
     * Set the creation date of the permission.
     *
     * @param \DateTime $createdAt
     */
    public function setCreatedAt(\DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * Get the last update date of the permission.
     *
     * @return \DateTime
     */
    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    /**
     * Set the last update date of the permission.
     *
     * @param \DateTime $updatedAt
     */
    public function setUpdatedAt(\DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    /**
     * Convert the permission to an array.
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
        ];
    }
}
