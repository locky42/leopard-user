<?php

namespace Leopard\User\Tests;

use Leopard\User\Models\BaseUser as User;
use Leopard\User\Services\AuthenticationService;
use PHPUnit\Framework\TestCase;

class AuthenticationServiceTest extends TestCase
{
    private AuthenticationService $authService;
    private User $testUser;

    protected function setUp(): void
    {
        // Clear session before each test
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        $_SESSION = [];

        // Create test user
        $this->testUser = new User();
        $this->testUser->setPassword('password123');
        
        // Set ID using reflection (for testing purposes)
        $reflection = new \ReflectionClass($this->testUser);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($this->testUser, 999);

        // Create auth service with user finder callbacks
        $this->authService = new AuthenticationService(
            userFinder: fn(string $identifier) => $identifier === 'testuser' ? $this->testUser : null,
            userFinderById: fn(int $id) => $id === 999 ? $this->testUser : null  // Mock ID
        );
    }

    protected function tearDown(): void
    {
        $this->authService->destroySession();
        $_SESSION = [];
    }

    public function testAuthenticateWithValidCredentials(): void
    {
        $user = $this->authService->authenticate('testuser', 'password123');
        
        $this->assertNotNull($user);
    }

    public function testAuthenticateWithInvalidEmail(): void
    {
        $user = $this->authService->authenticate('wronguser', 'password123');
        
        $this->assertNull($user);
    }

    public function testAuthenticateWithInvalidPassword(): void
    {
        $user = $this->authService->authenticate('testuser', 'wrongpassword');
        
        $this->assertNull($user);
    }

    public function testLogin(): void
    {
        $result = $this->authService->login($this->testUser);
        
        $this->assertTrue($result);
        $this->assertArrayHasKey('user_id', $_SESSION);
    }

    public function testLogout(): void
    {
        $this->authService->login($this->testUser);
        $this->assertTrue(isset($_SESSION['user_id']));
        
        $result = $this->authService->logout();
        
        $this->assertTrue($result);
        $this->assertFalse(isset($_SESSION['user_id']));
    }

    public function testGetCurrentUserAfterLogin(): void
    {
        $this->authService->login($this->testUser);
        
        $currentUser = $this->authService->getCurrentUser();
        
        $this->assertNotNull($currentUser);
        $this->assertSame($this->testUser, $currentUser);
    }

    public function testGetCurrentUserWhenNotLoggedIn(): void
    {
        $currentUser = $this->authService->getCurrentUser();
        
        $this->assertNull($currentUser);
    }

    public function testIsAuthenticatedWhenLoggedIn(): void
    {
        $this->authService->login($this->testUser);
        
        $this->assertTrue($this->authService->isAuthenticated());
    }

    public function testIsAuthenticatedWhenNotLoggedIn(): void
    {
        $this->assertFalse($this->authService->isAuthenticated());
    }

    public function testAttemptWithValidCredentials(): void
    {
        $user = $this->authService->attempt('testuser', 'password123');
        
        $this->assertNotNull($user);
        $this->assertTrue($this->authService->isAuthenticated());
    }

    public function testAttemptWithInvalidCredentials(): void
    {
        $user = $this->authService->attempt('testuser', 'wrongpassword');
        
        $this->assertNull($user);
        $this->assertFalse($this->authService->isAuthenticated());
    }

    public function testSessionPersistence(): void
    {
        // Login
        $this->authService->login($this->testUser);
        $sessionUserId = $_SESSION['user_id'];
        
        // Create new auth service instance (simulates new request)
        $newAuthService = new AuthenticationService(
            userFinder: fn(string $identifier) => $identifier === 'testuser' ? $this->testUser : null,
            userFinderById: fn(int $id) => $id === 999 ? $this->testUser : null  // Mock ID
        );
        
        // Restore session
        $_SESSION['user_id'] = $sessionUserId;
        
        $this->assertTrue($newAuthService->isAuthenticated());
        $this->assertNotNull($newAuthService->getCurrentUser());
    }

    public function testDestroySession(): void
    {
        $this->authService->login($this->testUser);
        $this->assertTrue($this->authService->isAuthenticated());
        
        $this->authService->destroySession();
        
        $this->assertFalse($this->authService->isAuthenticated());
    }
}
