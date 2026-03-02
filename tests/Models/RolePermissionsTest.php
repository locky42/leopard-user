<?php

namespace Leopard\User\Tests;

use Leopard\User\Models\RolePermissions;
use Leopard\User\Models\Role;
use Leopard\User\Models\Permission;
use PHPUnit\Framework\TestCase;

class RolePermissionsTest extends TestCase
{
    private RolePermissions $rolePermissions;
    private Role $role;
    private Permission $permission;

    protected function setUp(): void
    {
        $this->rolePermissions = new RolePermissions();
        
        $this->role = new Role();
        $this->role->setName('Manager');
        
        $this->permission = new Permission();
        $this->permission->setName('approve_requests');
        
        // Set IDs via reflection for testing
        $reflection = new \ReflectionClass($this->rolePermissions);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->rolePermissions, 1);
        
        $reflection = new \ReflectionClass($this->role);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->role, 2);
        
        $reflection = new \ReflectionClass($this->permission);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->permission, 3);
    }

    public function testRolePermissionsInitialization(): void
    {
        $this->assertInstanceOf(RolePermissions::class, $this->rolePermissions);
    }

    public function testSetAndGetRole(): void
    {
        $this->rolePermissions->setRole($this->role);

        $this->assertSame($this->role, $this->rolePermissions->getRole());
        $this->assertEquals('Manager', $this->rolePermissions->getRole()->getName());
    }

    public function testSetAndGetPermission(): void
    {
        $this->rolePermissions->setPermission($this->permission);

        $this->assertSame($this->permission, $this->rolePermissions->getPermission());
        $this->assertEquals('approve_requests', $this->rolePermissions->getPermission()->getName());
    }

    public function testSetRoleAndPermissionTogether(): void
    {
        $this->rolePermissions->setRole($this->role);
        $this->rolePermissions->setPermission($this->permission);

        $this->assertSame($this->role, $this->rolePermissions->getRole());
        $this->assertSame($this->permission, $this->rolePermissions->getPermission());
    }

    public function testToArray(): void
    {
        $this->rolePermissions->setRole($this->role);
        $this->rolePermissions->setPermission($this->permission);
        
        $array = $this->rolePermissions->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('role', $array);
        $this->assertArrayHasKey('permission', $array);
        $this->assertEquals('Manager', $array['role']);
        $this->assertEquals('approve_requests', $array['permission']);
    }

    public function testMultiplePermissionsForOneRole(): void
    {
        $permission2 = new Permission();
        $permission2->setName('view_reports');

        $rolePermissions1 = new RolePermissions();
        $rolePermissions1->setRole($this->role);
        $rolePermissions1->setPermission($this->permission);

        $rolePermissions2 = new RolePermissions();
        $rolePermissions2->setRole($this->role);
        $rolePermissions2->setPermission($permission2);

        $this->assertSame($this->role, $rolePermissions1->getRole());
        $this->assertSame($this->role, $rolePermissions2->getRole());
        $this->assertNotSame($rolePermissions1->getPermission(), $rolePermissions2->getPermission());
    }

    public function testGetId(): void
    {
        $this->assertIsInt($this->rolePermissions->getId());
    }
}
