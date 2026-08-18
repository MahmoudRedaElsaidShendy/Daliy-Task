# Unit Tests — DAILY IT Tasks

Simple PHPUnit test suite for critical functionality.

## Installation

```bash
# Install PHPUnit via Composer
composer require --dev phpunit/phpunit

# Or if Composer not available, download PHPUnit
wget https://phar.phpunit.de/phpunit-9.phar
chmod +x phpunit-9.phar
```

## Running Tests

```bash
# Run all tests
./vendor/bin/phpunit tests/

# Run specific test file
./vendor/bin/phpunit tests/TaskServiceTest.php

# Run with coverage report
./vendor/bin/phpunit --coverage-html coverage tests/
```

## Test Files

### tests/TaskServiceTest.php
```php
<?php
require_once __DIR__ . '/../config/bootstrap.php';

use PHPUnit\Framework\TestCase;

class TaskServiceTest extends TestCase
{
    public function testGenerateTaskNumber()
    {
        global $pdo;
        require_once __DIR__ . '/../src/Tasks/TaskService.php';
        
        $taskNo = generate_task_number($pdo);
        
        $this->assertMatchesRegularExpression('/^TASK-\d{4}-\d{6}$/', $taskNo);
    }
    
    public function testCalculateDuration()
    {
        // Test normal case
        $duration = calculate_duration_minutes('2026-01-01', '09:00', '10:30', false);
        $this->assertEquals(90, $duration);
        
        // Test overnight
        $duration = calculate_duration_minutes('2026-01-01', '22:00', '02:00', true);
        $this->assertEquals(240, $duration);
    }
}
```

### tests/AuthenticationTest.php
```php
<?php
require_once __DIR__ . '/../config/bootstrap.php';

use PHPUnit\Framework\TestCase;

class AuthenticationTest extends TestCase
{
    public function testPasswordHashing()
    {
        $password = 'TestPassword123';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $this->assertTrue(password_verify($password, $hash));
        $this->assertFalse(password_verify('WrongPassword', $hash));
    }
    
    public function testCSRFTokenGeneration()
    {
        $token = bin2hex(random_bytes(32));
        
        $this->assertEquals(64, strlen($token));
        $this->assertStringMatchesFormat('%x', $token);
    }
}
```

### tests/DatabaseTest.php
```php
<?php
require_once __DIR__ . '/../config/bootstrap.php';

use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase
{
    public function testDatabaseConnection()
    {
        global $pdo;
        
        $this->assertNotNull($pdo);
        $this->assertInstanceOf(PDO::class, $pdo);
    }
    
    public function testTablesExist()
    {
        global $pdo;
        
        $tables = ['users', 'tasks', 'roles', 'departments'];
        
        foreach ($tables as $table) {
            $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
            $stmt->execute([$table]);
            $this->assertTrue($stmt->rowCount() > 0, "Table $table not found");
        }
    }
}
```

## Continuous Integration (GitHub Actions)

Create `.github/workflows/tests.yml`:

```yaml
name: PHPUnit Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:5.7
        env:
          MYSQL_DATABASE: daily_it_tasks_test
          MYSQL_USER: test_user
          MYSQL_PASSWORD: test_password
          MYSQL_ROOT_PASSWORD: root_password
        options: >-
          --health-cmd="mysqladmin ping"
          --health-interval=10s
          --health-timeout=5s
          --health-retries=3
        ports:
          - 3306:3306
    
    steps:
    - uses: actions/checkout@v2
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '7.4'
        extensions: pdo, pdo_mysql
    
    - name: Install dependencies
      run: composer install
    
    - name: Setup database
      run: |
        mysql -h 127.0.0.1 -u root -proot_password < database/schema.sql
        mysql -h 127.0.0.1 -u root -proot_password < database/seeds.sql
    
    - name: Run tests
      run: ./vendor/bin/phpunit tests/
```

## Manual Testing Checklist

- [ ] Login with correct credentials works
- [ ] Login with wrong password fails
- [ ] Session timeout after 30 minutes
- [ ] Create task generates unique task number
- [ ] Edit task updates all fields correctly
- [ ] Delete task uses soft-delete (is_deleted = 1)
- [ ] Restore task sets is_deleted = 0
- [ ] Export to CSV creates valid file
- [ ] Export to Excel creates valid file
- [ ] File upload validates MIME type
- [ ] File upload respects size limit
- [ ] Supervisor can only see department tasks
- [ ] Employee can only see own tasks
- [ ] Admin can see all tasks
- [ ] Audit log records all actions
- [ ] Password reset token expires after 1 hour
- [ ] CSRF token validation prevents attacks

## Performance Testing

```bash
# Install Apache Bench
apt-get install apache2-utils

# Load test dashboard (100 concurrent requests)
ab -n 1000 -c 100 http://localhost/DAILY-TASKS/public/dashboard.php

# Load test task list
ab -n 1000 -c 100 http://localhost/DAILY-TASKS/public/task_list.php
```

## Browser Testing Tools

- Chrome DevTools → Network tab (check load times)
- Lighthouse → Accessibility, Performance, Best Practices
- OWASP ZAP → Security scanning

## Expected Results

✅ All tests should pass  
✅ Code coverage should exceed 80%  
✅ No SQL errors in logs  
✅ No PHP warnings or notices  
✅ Load test <500ms response time
