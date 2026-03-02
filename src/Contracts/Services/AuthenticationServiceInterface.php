<?php

namespace Leopard\User\Contracts\Services;

use Leopard\User\Contracts\Models\UserInterface;

/**
 * Interface for authentication services
 * Handles user login, logout, and authentication state
 */
interface AuthenticationServiceInterface
{
    /**
     * Authenticate user by credentials
     *
     * @param string $identifier User identifier (email, login, username, etc.)
     * @param string $password User password (plain text)
     * @return UserInterface|null Returns authenticated user or null on failure
     */
    public function authenticate(string $identifier, string $password): ?UserInterface;

    /**
     * Login user (creates session/token)
     *
     * @param UserInterface $user User to login
     * @return bool True on success
     */
    public function login(UserInterface $user): bool;

    /**
     * Logout current user
     *
     * @return bool True on success
     */
    public function logout(): bool;

    /**
     * Get currently authenticated user
     *
     * @return UserInterface|null Current user or null if not authenticated
     */
    public function getCurrentUser(): ?UserInterface;

    /**
     * Check if user is authenticated
     *
     * @return bool True if user is authenticated
     */
    public function isAuthenticated(): bool;

    /**
     * Attempt to authenticate and login in one step
     *
     * @param string $identifier User identifier (email, login, username, etc.)
     * @param string $password User password (plain text)
     * @return UserInterface|null Returns authenticated user or null on failure
     */
    public function attempt(string $identifier, string $password): ?UserInterface;
}
