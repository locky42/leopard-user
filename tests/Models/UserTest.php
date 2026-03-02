<?php

namespace Leopard\User\Tests;

use Leopard\User\Models\User;
use Leopard\User\Models\UserRole;
use Leopard\User\Models\Role;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User();
        
        // Set ID via reflection for testing
        $reflection = new \ReflectionClass($this->user);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->user, 1);
    }

    public function testUserInitialization(): void
    {
        $this->assertInstanceOf(User::class, $this->user);
        $this->assertInstanceOf(\DateTime::class, $this->user->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $this->user->getUpdatedAt());
        $this->assertTrue($this->user->isActive());
    }

    public function testSetAndVerifyPassword(): void
    {
        $plainPassword = 'MySecurePassword123!';
        $this->user->setPassword($plainPassword);

        $hashedPassword = $this->user->getPassword();
        $this->assertNotEmpty($hashedPassword);
        $this->assertNotEquals($plainPassword, $hashedPassword);
        $this->assertTrue($this->user->verifyPassword($plainPassword));
        $this->assertFalse($this->user->verifyPassword('WrongPassword'));
    }

    public function testSetAndGetPassword(): void
    {
        $password = 'TestPassword123';
        $this->user->setPassword($password);
        $hashedPassword = $this->user->getPassword();

        $this->assertNotEmpty($hashedPassword);
        $this->assertStringStartsWith('$2y$', $hashedPassword); // BCRYPT format
    }

    public function testAddRole(): void
    {
        $role = new Role();
        $role->setName('admin');
        
        $userRole = new UserRole();
        $userRole->setRole($role);
        $userRole->setUser($this->user);

        $this->user->addRole($userRole);
        $roles = $this->user->getRoles();
        $this->assertNotEmpty($roles);
    }

    public function testHasRole(): void
    {
        $role = new Role();
        $role->setName('admin');
        
        $userRole = new UserRole();
        $userRole->setRole($role);
        $userRole->setUser($this->user);

        $this->user->addRole($userRole);
        $this->assertTrue($this->user->hasRole('admin'));
        $this->assertFalse($this->user->hasRole('moderator'));
    }

    public function testSetAndGetCreatedAt(): void
    {
        $date = new \DateTime('2026-01-01 10:00:00');
        $this->user->setCreatedAt($date);

        $this->assertEquals($date, $this->user->getCreatedAt());
    }

    public function testSetAndGetUpdatedAt(): void
    {
        $date = new \DateTime('2026-02-01 15:30:00');
        $this->user->setUpdatedAt($date);

        $this->assertEquals($date, $this->user->getUpdatedAt());
    }

    public function testSetAndGetIsActive(): void
    {
        $this->assertTrue($this->user->isActive());
        $this->user->setIsActive(false);
        $this->assertFalse($this->user->isActive());
        $this->user->setIsActive(true);
        $this->assertTrue($this->user->isActive());
    }

    public function testToArray(): void
    {
        $this->user->setIsActive(true);
        $array = $this->user->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('createdAt', $array);
        $this->assertArrayHasKey('updatedAt', $array);
        $this->assertArrayHasKey('isActive', $array);
        $this->assertTrue($array['isActive']);
    }
}
