<?php

namespace Leopard\User\Tests;

use Leopard\User\Models\User;
use Leopard\User\Models\Role;
use Leopard\User\Models\Permission;
use Leopard\User\Models\UserRole;
use Leopard\User\Models\RolePermissions;
use Leopard\User\Services\AuthorizationService;
use PHPUnit\Framework\TestCase;

class AuthorizationServiceTest extends TestCase
{
    private AuthorizationService $authzService;
    private User $user;
    private Role $adminRole;
    private Role $editorRole;
    private Permission $readPermission;
    private Permission $writePermission;
    private Permission $deletePermission;

    protected function setUp(): void
    {
        $this->authzService = new AuthorizationService();
        
        // Create user
        $this->user = new User();
        
        // Create roles
        $this->adminRole = new Role();
        $this->adminRole->setName('admin');
        
        $this->editorRole = new Role();
        $this->editorRole->setName('editor');
        
        // Create permissions
        $this->readPermission = new Permission();
        $this->readPermission->setName('read');
        
        $this->writePermission = new Permission();
        $this->writePermission->setName('write');
        
        $this->deletePermission = new Permission();
        $this->deletePermission->setName('delete');
    }

    private function assignRoleToUser(User $user, Role $role): void
    {
        $userRole = new UserRole();
        $userRole->setUser($user);
        $userRole->setRole($role);
        $user->addRole($userRole);
    }

    private function assignPermissionToRole(Role $role, Permission $permission): void
    {
        $rolePermission = new RolePermissions();
        $rolePermission->setRole($role);
        $rolePermission->setPermission($permission);
        $role->addPermission($rolePermission);
    }

    public function testHasRoleWhenUserHasRole(): void
    {
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertTrue($this->authzService->hasRole($this->user, 'admin'));
    }

    public function testHasRoleWhenUserDoesNotHaveRole(): void
    {
        $this->assignRoleToUser($this->user, $this->editorRole);
        
        $this->assertFalse($this->authzService->hasRole($this->user, 'admin'));
    }

    public function testHasAnyRoleWhenUserHasOneRole(): void
    {
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertTrue($this->authzService->hasAnyRole($this->user, ['admin', 'editor']));
    }

    public function testHasAnyRoleWhenUserHasNoRoles(): void
    {
        $this->assertFalse($this->authzService->hasAnyRole($this->user, ['admin', 'editor']));
    }

    public function testHasAllRolesWhenUserHasAllRoles(): void
    {
        $this->assignRoleToUser($this->user, $this->adminRole);
        $this->assignRoleToUser($this->user, $this->editorRole);
        
        $this->assertTrue($this->authzService->hasAllRoles($this->user, ['admin', 'editor']));
    }

    public function testHasAllRolesWhenUserMissesOneRole(): void
    {
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertFalse($this->authzService->hasAllRoles($this->user, ['admin', 'editor']));
    }

    public function testHasPermissionWhenUserHasPermission(): void
    {
        $this->assignPermissionToRole($this->adminRole, $this->readPermission);
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertTrue($this->authzService->hasPermission($this->user, 'read'));
    }

    public function testHasPermissionWhenUserDoesNotHavePermission(): void
    {
        $this->assignPermissionToRole($this->adminRole, $this->readPermission);
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertFalse($this->authzService->hasPermission($this->user, 'delete'));
    }

    public function testHasAnyPermissionWhenUserHasOnePermission(): void
    {
        $this->assignPermissionToRole($this->adminRole, $this->readPermission);
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertTrue($this->authzService->hasAnyPermission($this->user, ['read', 'delete']));
    }

    public function testHasAnyPermissionWhenUserHasNoPermissions(): void
    {
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertFalse($this->authzService->hasAnyPermission($this->user, ['read', 'delete']));
    }

    public function testHasAllPermissionsWhenUserHasAllPermissions(): void
    {
        $this->assignPermissionToRole($this->adminRole, $this->readPermission);
        $this->assignPermissionToRole($this->adminRole, $this->writePermission);
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertTrue($this->authzService->hasAllPermissions($this->user, ['read', 'write']));
    }

    public function testHasAllPermissionsWhenUserMissesOnePermission(): void
    {
        $this->assignPermissionToRole($this->adminRole, $this->readPermission);
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $this->assertFalse($this->authzService->hasAllPermissions($this->user, ['read', 'write']));
    }

    public function testGetUserRoles(): void
    {
        $this->assignRoleToUser($this->user, $this->adminRole);
        $this->assignRoleToUser($this->user, $this->editorRole);
        
        $roles = $this->authzService->getUserRoles($this->user);
        
        $this->assertCount(2, $roles);
        $this->assertContains('admin', $roles);
        $this->assertContains('editor', $roles);
    }

    public function testGetUserRolesWhenUserHasNoRoles(): void
    {
        $roles = $this->authzService->getUserRoles($this->user);
        
        $this->assertCount(0, $roles);
    }

    public function testGetUserPermissions(): void
    {
        $this->assignPermissionToRole($this->adminRole, $this->readPermission);
        $this->assignPermissionToRole($this->adminRole, $this->writePermission);
        $this->assignPermissionToRole($this->editorRole, $this->readPermission);
        $this->assignRoleToUser($this->user, $this->adminRole);
        $this->assignRoleToUser($this->user, $this->editorRole);
        
        $permissions = $this->authzService->getUserPermissions($this->user);
        
        // Should have 2 unique permissions (read appears in both roles but counted once)
        $this->assertCount(2, $permissions);
        $this->assertContains('read', $permissions);
        $this->assertContains('write', $permissions);
    }

    public function testGetUserPermissionsWhenUserHasNoPermissions(): void
    {
        $this->assignRoleToUser($this->user, $this->adminRole);
        
        $permissions = $this->authzService->getUserPermissions($this->user);
        
        $this->assertCount(0, $permissions);
    }

    public function testPermissionsFromMultipleRoles(): void
    {
        // Admin role has read and write
        $this->assignPermissionToRole($this->adminRole, $this->readPermission);
        $this->assignPermissionToRole($this->adminRole, $this->writePermission);
        
        // Editor role has read and delete
        $this->assignPermissionToRole($this->editorRole, $this->readPermission);
        $this->assignPermissionToRole($this->editorRole, $this->deletePermission);
        
        // User has both roles
        $this->assignRoleToUser($this->user, $this->adminRole);
        $this->assignRoleToUser($this->user, $this->editorRole);
        
        // Should have all 3 unique permissions
        $permissions = $this->authzService->getUserPermissions($this->user);
        $this->assertCount(3, $permissions);
        $this->assertContains('read', $permissions);
        $this->assertContains('write', $permissions);
        $this->assertContains('delete', $permissions);
    }
}
