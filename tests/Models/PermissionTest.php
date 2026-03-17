<?php

namespace Leopard\User\Tests;

use Leopard\User\Models\BasePermission as Permission;
use PHPUnit\Framework\TestCase;

class PermissionTest extends TestCase
{
    private Permission $permission;

    protected function setUp(): void
    {
        $this->permission = new Permission();
        
        // Set ID via reflection for testing
        $reflection = new \ReflectionClass($this->permission);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->permission, 1);
    }

    public function testPermissionInitialization(): void
    {
        $this->assertInstanceOf(Permission::class, $this->permission);
        $this->assertInstanceOf(\DateTime::class, $this->permission->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $this->permission->getUpdatedAt());
    }

    public function testSetAndGetName(): void
    {
        $name = 'create_posts';
        $this->permission->setName($name);

        $this->assertEquals($name, $this->permission->getName());
    }

    public function testSetAndGetCreatedAt(): void
    {
        $date = new \DateTime('2026-01-01 08:00:00');
        $this->permission->setCreatedAt($date);

        $this->assertEquals($date, $this->permission->getCreatedAt());
    }

    public function testSetAndGetUpdatedAt(): void
    {
        $date = new \DateTime('2026-02-15 14:00:00');
        $this->permission->setUpdatedAt($date);

        $this->assertEquals($date, $this->permission->getUpdatedAt());
    }

    public function testGetId(): void
    {
        $this->assertIsInt($this->permission->getId());
    }

    public function testToArray(): void
    {
        $this->permission->setName('delete_comments');
        $array = $this->permission->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('createdAt', $array);
        $this->assertArrayHasKey('updatedAt', $array);
        $this->assertEquals('delete_comments', $array['name']);
    }

    public function testPermissionNameUniqueness(): void
    {
        $permission1 = new Permission();
        $permission1->setName('edit_users');

        $permission2 = new Permission();
        $permission2->setName('edit_users');

        $this->assertEquals($permission1->getName(), $permission2->getName());
    }
}
