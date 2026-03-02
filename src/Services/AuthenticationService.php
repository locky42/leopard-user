<?php

namespace Leopard\User\Services;

use Leopard\User\Contracts\Services\AuthenticationServiceInterface;
use Leopard\User\Contracts\Models\UserInterface;

/**
 * Authentication service implementation
 * Handles user login, logout, and session management
 */
class AuthenticationService implements AuthenticationServiceInterface
{
    private ?UserInterface $currentUser = null;
    private bool $sessionStarted = false;

    /**
     * @param callable $userFinder Callback to find user by identifier: fn(string $identifier): ?UserInterface
     * @param callable|null $userFinderById Callback to find user by ID: fn(int $id): ?UserInterface
     */
    public function __construct(
        private $userFinder,
        private $userFinderById = null
    ) {
        $this->initializeSession();
    }

    /**
     * Initialize PHP session if not already started
     */
    private function initializeSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
            $this->sessionStarted = true;
        }
    }

    /**
     * {@inheritDoc}
     */
    public function authenticate(string $identifier, string $password): ?UserInterface
    {
        $user = ($this->userFinder)($identifier);
        
        if ($user === null) {
            return null;
        }

        if (!$user->verifyPassword($password)) {
            return null;
        }

        return $user;
    }

    /**
     * {@inheritDoc}
     */
    public function login(UserInterface $user): bool
    {
        $this->currentUser = $user;
        $_SESSION['user_id'] = $user->getId();
        
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function logout(): bool
    {
        $this->currentUser = null;
        
        unset($_SESSION['user_id']);
        
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function getCurrentUser(): ?UserInterface
    {
        if ($this->currentUser !== null) {
            return $this->currentUser;
        }

        // Try to restore from session by ID
        if (isset($_SESSION['user_id']) && $this->userFinderById !== null) {
            $userId = $_SESSION['user_id'];
            $this->currentUser = ($this->userFinderById)($userId);
        }

        return $this->currentUser;
    }

    /**
     * {@inheritDoc}
     */
    public function isAuthenticated(): bool
    {
        return $this->getCurrentUser() !== null;
    }

    /**
     * {@inheritDoc}
     */
    public function attempt(string $identifier, string $password): ?UserInterface
    {
        $user = $this->authenticate($identifier, $password);
        
        if ($user !== null) {
            $this->login($user);
        }
        
        return $user;
    }

    /**
     * Destroy current session
     */
    public function destroySession(): void
    {
        $_SESSION = [];
        
        if ($this->sessionStarted) {
            session_destroy();
            $this->sessionStarted = false;
        }
        $this->currentUser = null;
    }
}
