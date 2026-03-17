<?php

namespace Leopard\User\Models;

use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Traits\PermissionModelTrait;
use Leopard\User\Contracts\Models\PermissionInterface;

#[ORM\Entity]
#[ORM\Table(name: "permissions")]
#[ORM\InheritanceType("SINGLE_TABLE")]
class BasePermission implements PermissionInterface
{
    use PermissionModelTrait;
}
