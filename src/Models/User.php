<?php

namespace Leopard\User\Models;

use Doctrine\ORM\Mapping as ORM;
use Leopard\User\Contracts\Models\UserInterface;
use Leopard\User\Traits\UserModelTrait;

#[ORM\Entity]
#[ORM\Table(name: "users")]
#[ORM\InheritanceType("SINGLE_TABLE")]
class User implements UserInterface
{
    use UserModelTrait;
}
