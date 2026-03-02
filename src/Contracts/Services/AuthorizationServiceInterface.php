<?php

namespace Leopard\User\Contracts\Services;

use Leopard\User\Contracts\Models\UserInterface;

/**
 * Interface for authorization services
 * Handles role and permission checks
 */
interface AuthorizationServiceInterface
{
    /**
     * Check if user has specific role
     *
     * @param UserInterface $user User to check
     * @param string $roleName Role name to check
     * @return bool True if user has the role
     */
    public function hasRole(UserInterface $user, string $roleName): bool;

    /**
     * Check if user has any of the specified roles
     *
     * @param UserInterface $user User to check
     * @param array $roleNames Array of role names
     * @return bool True if user has any of the roles
     */
    public function hasAnyRole(UserInterface $user, array $roleNames): bool;

    /**
     * Check if user has all specified roles
     *
     * @param UserInterface $user User to check
     * @param array $roleNames Array of role names
     * @return bool True if user has all roles
     */
    public function hasAllRoles(UserInterface $user, array $roleNames): bool;

    /**
     * Check if user has specific permission
     *
     * @param UserInterface $user User to check
     * @param string $permissionName Permission name to check
     * @return bool True if user has the permission
     */
    public function hasPermission(UserInterface $user, string $permissionName): bool;

    /**
     * Check if user has any of the specified permissions
     *
     * @param UserInterface $user User to check
     * @param array $permissionNames Array of permission names
     * @return bool True if user has any of the permissions
     */
    public function hasAnyPermission(UserInterface $user, array $permissionNames): bool;

    /**
     * Check if user has all specified permissions
     *
     * @param UserInterface $user User to check
     * @param array $permissionNames Array of permission names
     * @return bool True if user has all permissions
     */
    public function hasAllPermissions(UserInterface $user, array $permissionNames): bool;

    /**
     * Get all user roles
     *
     * @param UserInterface $user User to get roles for
     * @return array Array of role names
     */
    public function getUserRoles(UserInterface $user): array;

    /**
     * Get all user permissions (from all roles)
     *
     * @param UserInterface $user User to get permissions for
     * @return array Array of permission names
     */
    public function getUserPermissions(UserInterface $user): array;
}
