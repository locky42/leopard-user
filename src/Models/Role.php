<?php

namespace Leopard\User\Models;

use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Contracts\Models\RoleInterface;
use Leopard\User\Traits\RoleModelTrait;

#[ORM\Entity]
#[ORM\Table(name: "roles")]
#[ORM\InheritanceType("SINGLE_TABLE")]
class Role implements RoleInterface
{
    use RoleModelTrait;
}
