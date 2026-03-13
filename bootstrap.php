<?php

use Doctrine\ORM\Events;
use Doctrine\ORM\Tools\ResolveTargetEntityListener;
use Leopard\Doctrine\EntityManager;
use Leopard\Events\EventManager;
use Leopard\Doctrine\Events\InitEntityManagerEvent;

EventManager::addEvent(new InitEntityManagerEvent(), function () {
    $entityManager = EntityManager::getEntityManager();
    $config = $entityManager->getConfiguration();
    $paths = [ __DIR__ . '/src/Models' ];

    /** @var Doctrine\ORM\Mapping\Driver\AttributeDriver $existingDriver */
    $existingDriver = $config->getMetadataDriverImpl();
    $existingDriver->addPaths($paths);

    $evm = $entityManager->getEventManager();
    $resolveTargetEntityListener = new ResolveTargetEntityListener();

    $resolveTargetEntityListener->addResolveTargetEntity(
        \Leopard\User\Contracts\Models\UserInterface::class,
        \Leopard\User\Models\User::class, []
    );

    $resolveTargetEntityListener->addResolveTargetEntity(
        \Leopard\User\Contracts\Models\RoleInterface::class,
        \Leopard\User\Models\Role::class, []
    );

    $resolveTargetEntityListener->addResolveTargetEntity(
        \Leopard\User\Contracts\Models\PermissionInterface::class,
        \Leopard\User\Models\Permission::class, []
    );

    $evm->addEventListener(
        [Events::loadClassMetadata],
        $resolveTargetEntityListener
    );
});
