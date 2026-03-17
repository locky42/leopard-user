<?php

namespace Leopard\User\Models;

use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Traits\UserModelTrait;
use Leopard\User\Contracts\Models\UserInterface;

#[ORM\Entity]
#[ORM\Table(name: "users")]
#[ORM\InheritanceType("SINGLE_TABLE")]
class BaseUser implements UserInterface
{
    use UserModelTrait;
}
