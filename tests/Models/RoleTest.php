<?php

namespace Leopard\User\Tests;

use Leopard\User\Models\Role;
use Leopard\User\Models\Permission;
use Leopard\User\Models\RolePermissions;
use PHPUnit\Framework\TestCase;

class RoleTest extends TestCase
{
    private Role $role;

    protected function setUp(): void
    {
        $this->role = new Role();
        
        // Set ID via reflection for testing
        $reflection = new \ReflectionClass($this->role);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->role, 1);
    }

    public function testRoleInitialization(): void
    {
        $this->assertInstanceOf(Role::class, $this->role);
        $this->assertInstanceOf(\DateTime::class, $this->role->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $this->role->getUpdatedAt());
    }

    public function testSetAndGetName(): void
    {
        $name = 'Administrator';
        $this->role->setName($name);

        $this->assertEquals($name, $this->role->getName());
    }

    public function testSetAndGetCreatedAt(): void
    {
        $date = new \DateTime('2026-01-01 10:00:00');
        $this->role->setCreatedAt($date);

        $this->assertEquals($date, $this->role->getCreatedAt());
    }

    public function testSetAndGetUpdatedAt(): void
    {
        $date = new \DateTime('2026-02-01 15:30:00');
        $this->role->setUpdatedAt($date);

        $this->assertEquals($date, $this->role->getUpdatedAt());
    }

    public function testAddPermission(): void
    {
        $permission = new Permission();
        $permission->setName('create_posts');

        $rolePermission = new RolePermissions();
        $rolePermission->setPermission($permission);
        $rolePermission->setRole($this->role);

        $this->role->addPermission($rolePermission);
        $permissions = $this->role->getPermissions();
        
        $this->assertNotEmpty($permissions);
    }

    public function testHasPermission(): void
    {
        $permission = new Permission();
        $permission->setName('delete_users');

        $rolePermission = new RolePermissions();
        $rolePermission->setPermission($permission);
        $rolePermission->setRole($this->role);

        $this->role->addPermission($rolePermission);
        
        $this->assertTrue($this->role->hasPermission('delete_users'));
        $this->assertFalse($this->role->hasPermission('edit_settings'));
    }

    public function testRemovePermission(): void
    {
        $permission = new Permission();
        $permission->setName('view_reports');

        $rolePermission = new RolePermissions();
        $rolePermission->setPermission($permission);
        $rolePermission->setRole($this->role);

        $this->role->addPermission($rolePermission);
        $this->assertTrue($this->role->hasPermission('view_reports'));

        $this->role->removePermission($rolePermission);
        $this->assertFalse($this->role->hasPermission('view_reports'));
    }

    public function testCanAddMultiplePermissions(): void
    {
        $permission1 = new Permission();
        $permission1->setName('read');
        
        $permission2 = new Permission();
        $permission2->setName('write');

        $rolePermission1 = new RolePermissions();
        $rolePermission1->setPermission($permission1);
        $rolePermission1->setRole($this->role);

        $rolePermission2 = new RolePermissions();
        $rolePermission2->setPermission($permission2);
        $rolePermission2->setRole($this->role);

        $this->role->addPermission($rolePermission1);
        $this->role->addPermission($rolePermission2);

        $this->assertTrue($this->role->hasPermission('read'));
        $this->assertTrue($this->role->hasPermission('write'));
    }

    public function testToArray(): void
    {
        $this->role->setName('Editor');
        $array = $this->role->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('createdAt', $array);
        $this->assertArrayHasKey('updatedAt', $array);
        $this->assertEquals('Editor', $array['name']);
    }
}
