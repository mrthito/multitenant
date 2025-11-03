# Contributing to Laravel Multi-Tenant Package

First off, thank you for considering contributing to the Laravel Multi-Tenant Package! It's people like you that make this package better for everyone.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [How Can I Contribute?](#how-can-i-contribute)
- [Development Setup](#development-setup)
- [Pull Request Process](#pull-request-process)
- [Coding Standards](#coding-standards)
- [Testing Guidelines](#testing-guidelines)
- [Documentation](#documentation)
- [Community](#community)

---

## Code of Conduct

This project and everyone participating in it is governed by our [Code of Conduct](CODE_OF_CONDUCT.md). By participating, you are expected to uphold this code. Please report unacceptable behavior to prashantrijal.721@gmail.com.

---

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the existing issues to avoid duplicates. When you create a bug report, include as many details as possible:

**Bug Report Template:**

```markdown
**Description**
A clear and concise description of the bug.

**Steps to Reproduce**
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

**Expected Behavior**
What you expected to happen.

**Actual Behavior**
What actually happened.

**Environment**
- PHP Version: [e.g., 8.2.0]
- Laravel Version: [e.g., 12.0]
- Package Version: [e.g., 1.0.0]
- Database: [e.g., MySQL 8.0]
- OS: [e.g., Ubuntu 22.04]

**Additional Context**
Add any other context, screenshots, or logs about the problem.
```

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, provide:

- **Clear title and description**
- **Use case** - Why is this enhancement useful?
- **Possible implementation** - If you have ideas
- **Examples** - Show how it would work

### Pull Requests

We actively welcome your pull requests! Here's how to contribute:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes
4. Write or update tests
5. Update documentation
6. Commit your changes (`git commit -m 'Add amazing feature'`)
7. Push to the branch (`git push origin feature/amazing-feature`)
8. Open a Pull Request

---

## Development Setup

### Prerequisites

- PHP 8.2 or higher
- Composer
- Laravel 12.0 or higher
- MySQL/PostgreSQL/SQLite for testing

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/mrthito/multitenant.git
   cd multitenant
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create test database**
   ```bash
   touch database/database.sqlite
   ```

4. **Run tests to verify setup**
   ```bash
   composer test
   ```

### Development Commands

```bash
# Run tests
composer test

# Run tests with coverage
composer test:coverage

# Check code style
composer lint

# Fix code style
composer format

# Run static analysis
composer analyse
```

---

## Pull Request Process

### Before Submitting

- [ ] Read the [Code of Conduct](CODE_OF_CONDUCT.md)
- [ ] Check existing issues and PRs
- [ ] Run tests locally
- [ ] Update documentation if needed
- [ ] Add tests for new features
- [ ] Follow coding standards

### PR Title Format

Use conventional commit format:

- `feat: Add tenant impersonation feature`
- `fix: Resolve database connection leak`
- `docs: Update installation guide`
- `test: Add tests for domain detection`
- `refactor: Simplify tenant resolver logic`
- `perf: Optimize database queries`
- `chore: Update dependencies`

### PR Description Template

```markdown
## Description
Brief description of the changes.

## Type of Change
- [ ] Bug fix (non-breaking change which fixes an issue)
- [ ] New feature (non-breaking change which adds functionality)
- [ ] Breaking change (fix or feature that would cause existing functionality to not work as expected)
- [ ] Documentation update

## Motivation and Context
Why is this change required? What problem does it solve?

## How Has This Been Tested?
Describe the tests you ran to verify your changes.

## Screenshots (if appropriate)

## Checklist
- [ ] My code follows the code style of this project
- [ ] I have updated the documentation accordingly
- [ ] I have added tests to cover my changes
- [ ] All new and existing tests passed
- [ ] My changes generate no new warnings
- [ ] I have checked my code and corrected any misspellings
```

### Review Process

1. At least one maintainer review is required
2. All tests must pass
3. Code style checks must pass
4. No merge conflicts
5. Documentation must be updated

---

## Coding Standards

### PHP Style Guide

We follow [PSR-12](https://www.php-fig.org/psr/psr-12/) coding standard.

**Key Points:**

```php
<?php

namespace MrThito\MultiTenant\Services;

use Illuminate\Support\Facades\DB;
use MrThito\MultiTenant\Models\Tenant;

class TenantService
{
    /**
     * Create a new tenant.
     *
     * @param  array  $data
     * @return \MrThito\MultiTenant\Models\Tenant
     */
    public function create(array $data): Tenant
    {
        return DB::transaction(function () use ($data) {
            $tenant = Tenant::create([
                'name' => $data['name'],
                'domain' => $data['domain'],
                'database' => $data['database'],
            ]);

            event(new TenantCreated($tenant));

            return $tenant;
        });
    }
}
```

### Best Practices

1. **Use Type Hints**
   ```php
   public function getTenant(int $id): ?Tenant
   ```

2. **Document Your Code**
   ```php
   /**
    * Switch to tenant database.
    *
    * @param  \MrThito\MultiTenant\Models\Tenant  $tenant
    * @return void
    * @throws \MrThito\MultiTenant\Exceptions\TenantNotFoundException
    */
   ```

3. **Use Dependency Injection**
   ```php
   public function __construct(
       protected TenantRepository $repository,
       protected TenantService $service
   ) {}
   ```

4. **Follow Laravel Conventions**
   - Use Eloquent relationships
   - Use route model binding
   - Use form requests for validation
   - Use policies for authorization

5. **Write Clean Code**
   - Single Responsibility Principle
   - Keep methods small and focused
   - Use meaningful variable names
   - Avoid deep nesting

---

## Testing Guidelines

### Writing Tests

We use PHPUnit for testing. Every new feature should include tests.

**Test Structure:**

```php
<?php

namespace MrThito\MultiTenant\Tests\Unit;

use MrThito\MultiTenant\Models\Tenant;
use MrThito\MultiTenant\Tests\TestCase;

class TenantTest extends TestCase
{
    /** @test */
    public function it_can_create_a_tenant(): void
    {
        // Arrange
        $data = [
            'name' => 'Test Company',
            'domain' => 'test.example.com',
            'database' => 'tenant_test',
        ];

        // Act
        $tenant = Tenant::create($data);

        // Assert
        $this->assertInstanceOf(Tenant::class, $tenant);
        $this->assertEquals('test.example.com', $tenant->domain);
        $this->assertDatabaseHas('tenants', ['domain' => 'test.example.com']);
    }
}
```

### Test Categories

1. **Unit Tests** - Test individual methods
2. **Feature Tests** - Test complete features
3. **Integration Tests** - Test component interaction

### Coverage Requirements

- Minimum 80% code coverage
- 100% coverage for critical features
- All public methods should be tested

### Running Tests

```bash
# All tests
composer test

# Specific test
vendor/bin/phpunit --filter TenantTest

# With coverage
composer test:coverage
```

---

## Documentation

### Documentation Standards

1. **Code Comments**
   - Use PHPDoc for all public methods
   - Explain complex logic
   - Keep comments up-to-date

2. **README Updates**
   - Add new features to README
   - Include usage examples
   - Update table of contents

3. **Changelog**
   - Follow [Keep a Changelog](https://keepachangelog.com/) format
   - Document breaking changes
   - Include migration guides

### Documentation Checklist

- [ ] PHPDoc comments for all public methods
- [ ] Update README.md with new features
- [ ] Add usage examples
- [ ] Update CHANGELOG.md
- [ ] Update package plan if applicable
- [ ] Add inline code comments for complex logic

---

## Community

### Communication Channels

- **GitHub Issues** - Bug reports and feature requests
- **GitHub Discussions** - Questions and general discussion
- **Email** - prashantrijal.721@gmail.com

### Getting Help

- Check existing documentation
- Search closed issues
- Ask in GitHub Discussions
- Contact maintainers

---

## Development Priorities

Refer to [PACKAGE_PLAN.md](PACKAGE_PLAN.md) for implementation priorities.

### Current Focus Areas

1. Core Tenant Management
2. Database Management
3. Middleware System
4. Testing Coverage

### Future Roadmap

- Advanced tenant features
- Performance optimizations
- Additional database drivers
- Enhanced monitoring

---

## Commit Message Guidelines

### Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types

- **feat**: New feature
- **fix**: Bug fix
- **docs**: Documentation
- **style**: Formatting
- **refactor**: Code restructuring
- **test**: Adding tests
- **chore**: Maintenance

### Examples

```bash
feat(commands): add tenant impersonation command

Add ability for admins to impersonate tenants for debugging purposes.
Includes logging and automatic session restoration.

Closes #123
```

```bash
fix(middleware): prevent tenant context leak between requests

Ensure tenant context is properly cleared after each request
to prevent data leaking between different tenant requests.
```

---

## Recognition

Contributors will be:
- Listed in README.md
- Mentioned in release notes
- Credited in CHANGELOG.md

---

## Questions?

Don't hesitate to reach out:

- Open a [Discussion](https://github.com/mrthito/multitenant/discussions)
- Email: prashantrijal.721@gmail.com
- Create an [Issue](https://github.com/mrthito/multitenant/issues)

---

## License

By contributing, you agree that your contributions will be licensed under the [MIT License](LICENSE.md).

---

<p align="center">
    <strong>Thank you for contributing!</strong>
</p>

<p align="center">
    <em>Every contribution, no matter how small, makes a difference.</em>
</p>

