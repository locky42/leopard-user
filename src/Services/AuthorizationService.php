<?php

namespace Leopard\User\Services;

use Leopard\User\Contracts\Services\AuthorizationServiceInterface;
use Leopard\User\Contracts\Models\UserInterface;

/**
 * Authorization service implementation
 * Handles role and permission checks
 */
class AuthorizationService implements AuthorizationServiceInterface
{
    /**
     * {@inheritDoc}
     */
    public function hasRole(UserInterface $user, string $roleName): bool
    {
        $roles = $this->getUserRoles($user);
        return in_array($roleName, $roles, true);
    }

    /**
     * {@inheritDoc}
     */
    public function hasAnyRole(UserInterface $user, array $roleNames): bool
    {
        $userRoles = $this->getUserRoles($user);
        
        foreach ($roleNames as $roleName) {
            if (in_array($roleName, $userRoles, true)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * {@inheritDoc}
     */
    public function hasAllRoles(UserInterface $user, array $roleNames): bool
    {
        $userRoles = $this->getUserRoles($user);
        
        foreach ($roleNames as $roleName) {
            if (!in_array($roleName, $userRoles, true)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function hasPermission(UserInterface $user, string $permissionName): bool
    {
        $permissions = $this->getUserPermissions($user);
        return in_array($permissionName, $permissions, true);
    }

    /**
     * {@inheritDoc}
     */
    public function hasAnyPermission(UserInterface $user, array $permissionNames): bool
    {
        $userPermissions = $this->getUserPermissions($user);
        
        foreach ($permissionNames as $permissionName) {
            if (in_array($permissionName, $userPermissions, true)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * {@inheritDoc}
     */
    public function hasAllPermissions(UserInterface $user, array $permissionNames): bool
    {
        $userPermissions = $this->getUserPermissions($user);
        
        foreach ($permissionNames as $permissionName) {
            if (!in_array($permissionName, $userPermissions, true)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function getUserRoles(UserInterface $user): array
    {
        $roles = [];
        
        foreach ($user->getRoles() as $userRole) {
            $role = $userRole->getRole();
            if ($role !== null) {
                $roles[] = $role->getName();
            }
        }
        
        return array_unique($roles);
    }

    /**
     * {@inheritDoc}
     */
    public function getUserPermissions(UserInterface $user): array
    {
        $permissions = [];
        
        foreach ($user->getRoles() as $userRole) {
            $role = $userRole->getRole();
            if ($role === null) {
                continue;
            }
            
            foreach ($role->getPermissions() as $rolePermission) {
                $permission = $rolePermission->getPermission();
                if ($permission !== null) {
                    $permissions[] = $permission->getName();
                }
            }
        }
        
        return array_unique($permissions);
    }
}
