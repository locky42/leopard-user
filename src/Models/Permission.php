<?php

namespace Leopard\User\Models;

use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Contracts\Models\PermissionInterface;
use Leopard\User\Traits\PermissionModelTrait;

#[ORM\Entity]
#[ORM\Table(name: "permissions")]
#[ORM\InheritanceType("SINGLE_TABLE")]
class Permission implements PermissionInterface
{
    use PermissionModelTrait;
}
