# Leopard User Module

`locky42/leopard-user` is a PHP library for user management, authentication, and authorization with RBAC-style roles and permissions.

## Features

- User, role, and permission models
- Authentication service (login, logout, current user, session restore)
- Authorization service (role and permission checks)
- Password hashing via `password_hash()` (bcrypt)
- Contract-based architecture (interfaces + factory-based overrides)
- PHPUnit test coverage

## Requirements

- PHP `>= 8.3`
- `doctrine/orm ^3`

## Testing

You can run package tests via PHPUnit or using the repository helper script.

- Run PHPUnit directly:

```bash
vendor/bin/phpunit --testsuite=leopard-user
```

- Using the repository helper script (from project root):

```bash
./run-tests.sh leopard-user
```

The helper accepts either a PHPUnit `testsuite` name (as above) or a composer test script (for example `test:admin`).

## Doctrine integration

This package registers its entity mappings without overwriting the global metadata driver. It uses `getMetadataDriverImpl()` to merge package model paths into the existing driver. This prevents one package from hiding mappings from another package (which would otherwise result in only one package's tables being created).

If you're writing your own package bootstrap, follow the same approach:

1. Get the current driver with `$config->getMetadataDriverImpl()`.
2. If the driver is a `MappingDriverChain`, call `addDriver()` to register an `AttributeDriver` for your package paths and namespace.
3. If it's a single driver, create a `MappingDriverChain`, add the existing driver and then add your package's `AttributeDriver`, then call `$config->setMetadataDriverImpl($chain)` once.

Example (conceptual):

```php
$existing = $config->getMetadataDriverImpl();
// if $existing is a MappingDriverChain: $existing->addDriver(new AttributeDriver([$paths]), 'My\\Pkg\\Models');
// otherwise create a chain, add $existing and your AttributeDriver, then set it back with setMetadataDriverImpl
```

## Quick Start

### Authentication

```php
use Leopard\User\Contracts\Models\UserInterface;
use Leopard\User\Models\User;
use Leopard\User\Services\AuthenticationService;

$userFinder = function (string $identifier) use ($entityManager): ?UserInterface {
    return $entityManager->getRepository(User::class)
        ->findOneBy(['email' => $identifier]);
};

$userFinderById = function (int $id) use ($entityManager): ?UserInterface {
    return $entityManager->getRepository(User::class)->find($id);
};

$authService = new AuthenticationService($userFinder, $userFinderById);

$user = $authService->attempt('john@example.com', 'password123');
if ($user !== null) {
    echo 'Login successful';
}

if ($authService->isAuthenticated()) {
    $currentUser = $authService->getCurrentUser();
}

$authService->logout();
```

### Authorization

```php
use Leopard\User\Services\AuthorizationService;

$authzService = new AuthorizationService();

if ($authzService->hasRole($user, 'admin')) {
    echo 'User is an admin';
}

if ($authzService->hasPermission($user, 'posts.delete')) {
    echo 'User can delete posts';
}
```

## Service APIs

### `AuthenticationService`

Namespace:
- `Leopard\User\Contracts\Services\AuthenticationServiceInterface`
- `Leopard\User\Services\AuthenticationService`

Methods:

| Method | Description | Returns |
|---|---|---|
| `authenticate(string $identifier, string $password)` | Validate credentials | `UserInterface|null` |
| `login(UserInterface $user)` | Log in a user | `bool` |
| `logout()` | Log out current user | `bool` |
| `getCurrentUser()` | Get current authenticated user | `UserInterface|null` |
| `isAuthenticated()` | Check authentication state | `bool` |
| `attempt(string $identifier, string $password)` | Authenticate + login | `UserInterface|null` |
| `destroySession()` | Destroy session data | `void` |

### `AuthorizationService`

Namespace:
- `Leopard\User\Contracts\Services\AuthorizationServiceInterface`
- `Leopard\User\Services\AuthorizationService`

Methods:

| Method | Description | Returns |
|---|---|---|
| `hasRole(UserInterface $user, string $roleName)` | Check one role | `bool` |
| `hasAnyRole(UserInterface $user, array $roleNames)` | Check any role | `bool` |
| `hasAllRoles(UserInterface $user, array $roleNames)` | Check all roles | `bool` |
| `hasPermission(UserInterface $user, string $permissionName)` | Check one permission | `bool` |
| `hasAnyPermission(UserInterface $user, array $permissionNames)` | Check any permission | `bool` |
| `hasAllPermissions(UserInterface $user, array $permissionNames)` | Check all permissions | `bool` |
| `getUserRoles(UserInterface $user)` | Get all user role names | `array` |
| `getUserPermissions(UserInterface $user)` | Get all user permission names | `array` |

## Contracts

### Model contracts

- `Leopard\User\Contracts\Models\UserInterface`
- `Leopard\User\Contracts\Models\RoleInterface`
- `Leopard\User\Contracts\Models\PermissionInterface`
- `Leopard\User\Contracts\Models\UserRoleInterface`
- `Leopard\User\Contracts\Models\RolePermissionsInterface`

### Service contracts

- `Leopard\User\Contracts\Services\AuthenticationServiceInterface`
- `Leopard\User\Contracts\Services\AuthorizationServiceInterface`

Use contracts in your own code instead of concrete classes:

```php
use Leopard\User\Contracts\Models\UserInterface;

public function createUser(UserInterface $user): void
{
    // ...
}
```

## Model Overriding with `ContractFactory`

You can override default implementations outside this package using `Leopard\Core\Factory\ContractFactory`.

### Register and create by contract

```php
use Leopard\Core\Factory\ContractFactory;
use Leopard\User\Contracts\Models\UserInterface;
use Leopard\User\Contracts\Models\RoleInterface;
use Leopard\User\Contracts\Models\UserRoleInterface;
use Leopard\User\Models\User;
use Leopard\User\Models\Role;
use Leopard\User\Models\UserRole;

ContractFactory::register(UserInterface::class, User::class);
ContractFactory::register(RoleInterface::class, Role::class);
ContractFactory::register(UserRoleInterface::class, UserRole::class);

$user = ContractFactory::create(UserInterface::class);
$role = ContractFactory::create(RoleInterface::class);
$userRole = ContractFactory::create(UserRoleInterface::class);
```

### Register a custom implementation

```php
namespace MyProject\Models;

use Leopard\User\Contracts\Models\UserInterface;
use Leopard\User\Models\User as BaseUser;

class CustomUser extends BaseUser implements UserInterface
{
    public function getDisplayName(): string
    {
        return 'User#' . $this->getId();
    }
}
```

```php
use Leopard\Core\Factory\ContractFactory;
use Leopard\User\Contracts\Models\UserInterface;
use MyProject\Models\CustomUser;

ContractFactory::register(UserInterface::class, CustomUser::class);
```

### Factory utilities

- `ContractFactory::getMapping($interface)`
- `ContractFactory::getMappings()`
- `ContractFactory::hasMapping($interface)`
- `ContractFactory::unregister($interface)`
- `ContractFactory::clear()` / `ContractFactory::reset()`

### Override requirements

1. The class must implement the target interface.
2. The class must be instantiable by the factory (`new $className()`), so avoid required constructor args.
3. Extending package models is usually easier than implementing contracts from scratch.

## RBAC Example

```php
use Leopard\User\Models\Permission;
use Leopard\User\Models\Role;
use Leopard\User\Models\RolePermissions;
use Leopard\User\Models\User;
use Leopard\User\Models\UserRole;

$read = new Permission();
$read->setName('posts.read');

$editor = new Role();
$editor->setName('editor');

$rolePermission = new RolePermissions();
$rolePermission->setRole($editor);
$rolePermission->setPermission($read);
$editor->addPermission($rolePermission);

$user = new User();
$user->setPassword('password123');

$userRole = new UserRole();
$userRole->setUser($user);
$userRole->setRole($editor);
$user->addRole($userRole);
```

## Security Notes

- Always use HTTPS for credential transfer.
- Set secure session cookies (`httponly`, `secure`, `samesite`).
- Limit session lifetime.
- Log failed login attempts.
- Use CSRF protection for state-changing requests.

## Package Structure

```text
leopard-user/
├── src/
│   ├── Contracts/
│   │   ├── Models/
│   │   └── Services/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   ├── UserRole.php
│   │   └── RolePermissions.php
│   └── Services/
│       ├── AuthenticationService.php
│       └── AuthorizationService.php
└── tests/
```
