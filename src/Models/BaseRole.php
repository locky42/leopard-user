<?php

namespace Leopard\User\Models;

use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Traits\RoleModelTrait;
use Leopard\User\Contracts\Models\RoleInterface;

#[ORM\Entity]
#[ORM\Table(name: "roles")]
#[ORM\InheritanceType("SINGLE_TABLE")]
class BaseRole implements RoleInterface
{
    use RoleModelTrait;
}
