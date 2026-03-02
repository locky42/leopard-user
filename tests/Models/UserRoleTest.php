<?php

namespace Leopard\User\Tests;

use Leopard\User\Models\UserRole;
use Leopard\User\Models\User;
use Leopard\User\Models\Role;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    private UserRole $userRole;
    private User $user;
    private Role $role;

    protected function setUp(): void
    {
        $this->userRole = new UserRole();
        
        $this->user = new User();
        
        $this->role = new Role();
        $this->role->setName('Moderator');
        
        // Set IDs via reflection for testing
        $reflection = new \ReflectionClass($this->userRole);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->userRole, 1);
        
        $reflection = new \ReflectionClass($this->user);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->user, 2);
        
        $reflection = new \ReflectionClass($this->role);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->role, 3);
    }

    public function testUserRoleInitialization(): void
    {
        $this->assertInstanceOf(UserRole::class, $this->userRole);
    }

    public function testSetAndGetUser(): void
    {
        $this->userRole->setUser($this->user);

        $this->assertSame($this->user, $this->userRole->getUser());
    }

    public function testSetAndGetRole(): void
    {
        $this->userRole->setRole($this->role);

        $this->assertSame($this->role, $this->userRole->getRole());
        $this->assertEquals('Moderator', $this->userRole->getRole()->getName());
    }

    public function testSetUserAndRoleTogether(): void
    {
        $this->userRole->setUser($this->user);
        $this->userRole->setRole($this->role);

        $this->assertSame($this->user, $this->userRole->getUser());
        $this->assertSame($this->role, $this->userRole->getRole());
    }

    public function testToArray(): void
    {
        $this->userRole->setUser($this->user);
        $this->userRole->setRole($this->role);
        
        $array = $this->userRole->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('user', $array);
        $this->assertArrayHasKey('role', $array);
        $this->assertEquals('Moderator', $array['role']);
    }

    public function testMultipleRolesForOneUser(): void
    {
        $role2 = new Role();
        $role2->setName('Editor');

        $userRole1 = new UserRole();
        $userRole1->setUser($this->user);
        $userRole1->setRole($this->role);

        $userRole2 = new UserRole();
        $userRole2->setUser($this->user);
        $userRole2->setRole($role2);

        $this->assertSame($this->user, $userRole1->getUser());
        $this->assertSame($this->user, $userRole2->getUser());
        $this->assertNotSame($userRole1->getRole(), $userRole2->getRole());
    }

    public function testGetId(): void
    {
        $this->assertIsInt($this->userRole->getId());
    }
}
