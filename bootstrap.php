<?php

use Leopard\Events\EventManager;
use Leopard\Doctrine\EntityManager;
use Leopard\Doctrine\Events\AfterInitEntityManagerEvent;
use Leopard\Doctrine\Events\BeforeInitEntityManagerEvent;
use Leopard\Doctrine\ResolveTargetEntityRegistry;

EventManager::addEvent(new BeforeInitEntityManagerEvent(), function () {
    ResolveTargetEntityRegistry::addResolveTargetEntity(
        \Leopard\User\Contracts\Models\UserInterface::class,
        \Leopard\User\Models\BaseUser::class,
        []
    );

    ResolveTargetEntityRegistry::addResolveTargetEntity(
        \Leopard\User\Contracts\Models\RoleInterface::class,
        \Leopard\User\Models\BaseRole::class,
        []
    );

    ResolveTargetEntityRegistry::addResolveTargetEntity(
        \Leopard\User\Contracts\Models\PermissionInterface::class,
        \Leopard\User\Models\BasePermission::class,
        []
    );
});

EventManager::addEvent(new AfterInitEntityManagerEvent(), function () {
    $entityManager = EntityManager::getEntityManager();
    $config = $entityManager->getConfiguration();
    $paths = [ __DIR__ . '/src/Models' ];

    /** @var Doctrine\ORM\Mapping\Driver\AttributeDriver $existingDriver */
    $existingDriver = $config->getMetadataDriverImpl();
    $existingDriver->addPaths($paths);
});
